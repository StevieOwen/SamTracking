<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderService
{
    public function __construct(
        protected WorkflowNotificationService $notifications
    ) {
    }

    /**
     * Register an order and its items.
     */
    public function createOrder(
        User $agent,
        array $data,
        array $files = []
    ): Order {
        $uploadedPaths = [];

        try {
            return DB::transaction(function () use (
                $agent,
                $data,
                $files,
                &$uploadedPaths
            ) {
                $order = Order::create([
                    'order_number' => $this->generateOrderNumber(),
                    'vendor_name' => $data['vendor_name'],
                    'vendor_order_reference' =>
                        $data['vendor_order_reference'] ?? null,
                    'purchase_date' => $data['purchase_date'],
                    'currency' => strtoupper($data['currency']),
                    'total_amount' =>
                        $this->calculateTotal($data['items']),
                    'status' => 'active',
                    'agent_id' => $agent->user_id,
                ]);

                // Create order items.
                foreach ($data['items'] as $item) {
                    $order->orderItems()->create([
                        'item_name' => $item['item_name'],
                        'description' => $item['description'] ?? null,
                        'sku' => $item['sku'] ?? null,
                        'quantity' => $item['quantity'],
                        'unit_of_measure' =>
                            $item['unit_of_measure'] ?? null,
                        'unit_price' => $item['unit_price'] ?? null,
                    ]);
                }

                // Upload categorized attachments.
                foreach ($files as $category => $categoryFiles) {
                    if (!$categoryFiles) {
                        continue;
                    }

                    $categoryFiles = is_array($categoryFiles)
                        ? $categoryFiles
                        : [$categoryFiles];

                    foreach ($categoryFiles as $file) {
                        $this->storeAttachment(
                            $order,
                            $agent,
                            $file,
                            $category,
                            $uploadedPaths
                        );
                    }
                }

                // Record audit activity.
                $order->activityLogs()->create([
                    'user_id' => $agent->user_id,
                    'action' => 'order.created',
                    'description' =>
                        'Agent registered a purchased order.',
                    'properties' => [
                        'order_number' => $order->order_number,
                        'vendor_name' => $order->vendor_name,
                        'items_count' => count($data['items']),
                        'total_amount' => $order->total_amount,
                        'currency' => $order->currency,
                    ],
                    'created_at' => now(),
                ]);

                // Notify active receivers and managers after commit.
                $this->notifications->notifyRoles(
                    ['receiver', 'manager'],
                    'new_orders',
                    'New order registered',
                    "Order {$order->order_number} was registered by {$agent->name}.",
                    [
                        'receiver' => route('receiver.dashboard'),
                        'manager' => route('manager.dashboard'),
                    ],
                    $agent->user_id
                );

                return $order->load([
                    'agent',
                    'orderItems',
                    'attachments',
                ]);
            });
        } catch (Throwable $exception) {
            // Remove uploaded R2 files if the DB transaction fails.
            foreach ($uploadedPaths as $path) {
                try {
                    Storage::disk('s3')->delete($path);
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            throw $exception;
        }
    }

    /**
     * Update order information.
     */
    public function updateOrder(
        Order $order,
        User $agent,
        array $data
    ): Order {
        return DB::transaction(function () use (
            $order,
            $agent,
            $data
        ) {
            $this->ensureOwnership($order, $agent);

            if ($order->status !== 'active') {
                throw ValidationException::withMessages([
                    'order' =>
                        'A cancelled order cannot be updated.',
                ]);
            }

            if (isset($data['currency'])) {
                $data['currency'] = strtoupper($data['currency']);
            }

            $before = $order->only([
                'vendor_name',
                'vendor_order_reference',
                'purchase_date',
                'currency',
            ]);

            $order->update($data);

            $order->activityLogs()->create([
                'user_id' => $agent->user_id,
                'action' => 'order.updated',
                'description' =>
                    'Agent updated order information.',
                'properties' => [
                    'before' => $before,
                    'after' => $order->only(array_keys($before)),
                ],
                'created_at' => now(),
            ]);

            return $order->fresh([
                'orderItems',
                'attachments',
            ]);
        });
    }

    /**
     * Cancel an order.
     */
    public function cancelOrder(
        Order $order,
        User $agent,
        string $reason
    ): Order {
        return DB::transaction(function () use (
            $order,
            $agent,
            $reason
        ) {
            $this->ensureOwnership($order, $agent);

            if ($order->status !== 'active') {
                throw ValidationException::withMessages([
                    'order' =>
                        'This order has already been cancelled.',
                ]);
            }

            // Cancellation is blocked once a shipment exists.
            if ($order->shipments()->exists()) {
                throw ValidationException::withMessages([
                    'order' =>
                        'This order cannot be cancelled because shipment information has already been recorded. Contact the manager for assistance.',
                ]);
            }

            $order->update([
                'status' => 'cancelled',
                'cancelled_by' => $agent->user_id,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            $order->activityLogs()->create([
                'user_id' => $agent->user_id,
                'action' => 'order.cancelled',
                'description' => 'Agent cancelled an order.',
                'properties' => [
                    'order_number' => $order->order_number,
                    'reason' => $reason,
                ],
                'created_at' => now(),
            ]);

            // Notify active receivers and managers after commit.
            $this->notifications->notifyRoles(
                ['receiver', 'manager'],
                'new_orders',
                'Order cancelled',
                "Order {$order->order_number} was cancelled by {$agent->name}.",
                [
                    'receiver' => route('receiver.dashboard'),
                    'manager' => route('manager.dashboard'),
                ],
                $agent->user_id
            );

            return $order->fresh();
        });
    }

    /**
     * Generate a unique order reference.
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(Str::random(8));
        } while (
            Order::where('order_number', $number)->exists()
        );

        return $number;
    }

    /**
     * Calculate order total from item quantities and unit prices.
     *
     * Return null if any item has no unit price.
     */
    private function calculateTotal(array $items): ?string
    {
        foreach ($items as $item) {
            if (
                !array_key_exists('unit_price', $item)
                || $item['unit_price'] === null
                || $item['unit_price'] === ''
            ) {
                return null;
            }
        }

        $totalInCents = 0;

        foreach ($items as $item) {
            $lineTotal = round(
                (float) $item['quantity']
                * (float) $item['unit_price'],
                2
            );

            $totalInCents += (int) round(
                $lineTotal * 100
            );
        }

        return number_format(
            $totalInCents / 100,
            2,
            '.',
            ''
        );
    }

    /**
     * Save an attachment to Cloudflare R2.
     */
    private function storeAttachment(
        Order $order,
        User $agent,
        UploadedFile $file,
        string $category,
        array &$uploadedPaths
    ): void {
        $allowedCategories = [
            'purchase_invoice',
            'product_photos',
            'supporting_documents',
        ];

        if (!in_array($category, $allowedCategories, true)) {
            throw new \InvalidArgumentException(
                'Invalid attachment category.'
            );
        }

        $storedCategory = match ($category) {
            'purchase_invoice' => 'purchase_invoice',
            'product_photos' => 'product_photo',
            'supporting_documents' => 'supporting_document',
        };

        $path = $file->store(
            'orders/' . $order->id . '/attachments',
            's3'
        );

        if (!$path) {
            throw new \RuntimeException(
                'The attachment could not be uploaded.'
            );
        }

        $uploadedPaths[] = $path;

        $order->attachments()->create([
            'uploaded_by' => $agent->user_id,
            'category' => $storedCategory,
            'original_filename' =>
                $file->getClientOriginalName(),
            'disk' => 's3',
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_at' => now(),
            'retention_until' => now()->addYear(),
        ]);
    }

    /**
     * Verify that the order belongs to the agent.
     */
    private function ensureOwnership(
        Order $order,
        User $agent
    ): void {
        if ($order->agent_id !== $agent->user_id) {
            abort(
                403,
                'You are not authorized to manage this order.'
            );
        }
    }
}