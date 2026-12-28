<?php

namespace App\Services;

use App\Models\Activity_log;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\Shipment_item;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function __construct(
        protected WorkflowNotificationService $notifications
    ) {
    }

    /**
     * Register shipment information for an agent's order.
     */
    public function createShipment(
        User $agent,
        array $data
    ): Shipment {
        return DB::transaction(function () use ($agent, $data) {
            // Lock the order to prevent concurrent shipment quantity changes.
            $order = Order::query()
                ->where('agent_id', $agent->user_id)
                ->lockForUpdate()
                ->findOrFail($data['order_id']);

            if ($order->status !== 'active') {
                throw ValidationException::withMessages([
                    'order_id' =>
                        'A cancelled order cannot receive shipment information.',
                ]);
            }

            $orderItems = $order->orderItems()
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($orderItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'This order has no items to ship.',
                ]);
            }

            $submittedIds = collect($data['items'])
                ->pluck('order_item_id')
                ->map(fn ($id) => (string) $id);

            if ($submittedIds->duplicates()->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'An order item cannot be repeated in the same shipment.',
                ]);
            }

            // Validate each requested item and its remaining quantity.
            foreach ($data['items'] as $index => $itemData) {
                $orderItem = $orderItems->get(
                    $itemData['order_item_id']
                );

                if (!$orderItem) {
                    throw ValidationException::withMessages([
                        "items.{$index}.order_item_id" =>
                            'The selected item does not belong to this order.',
                    ]);
                }

                $orderedMilliUnits = $this->toMilliUnits(
                    $orderItem->quantity
                );

                $alreadyShippedMilliUnits = $this->toMilliUnits(
                    $orderItem->shipmentItems()->sum('quantity')
                );

                $requestedMilliUnits = $this->toMilliUnits(
                    $itemData['quantity']
                );

                $remainingMilliUnits =
                    $orderedMilliUnits - $alreadyShippedMilliUnits;

                if ($requestedMilliUnits <= 0) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" =>
                            'Shipment quantity must be greater than zero.',
                    ]);
                }

                if ($requestedMilliUnits > $remainingMilliUnits) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" =>
                            "The requested quantity exceeds the remaining quantity for {$orderItem->item_name}.",
                    ]);
                }
            }

            $shipment = Shipment::create([
                'order_id' => $order->id,
                'carrier' => $data['carrier'],
                'tracking_number' =>
                    $data['tracking_number'] ?? null,
                'shipment_date' => $data['shipment_date'],
                'expected_delivery_date' =>
                    $data['expected_delivery_date'] ?? null,
                'tracking_url' => $data['tracking_url'] ?? null,
                'carrier_status' => $data['carrier_status'] ?? null,
                'status' => !empty($data['tracking_number'])
                    ? 'in_transit'
                    : 'awaiting_shipment_info',
            ]);

            // Create the shipment-item records.
            foreach ($data['items'] as $itemData) {
                Shipment_item::create([
                    'shipment_id' => $shipment->id,
                    'order_item_id' => $itemData['order_item_id'],
                    'quantity' => $itemData['quantity'],
                ]);
            }

            // Record audit activity.
            Activity_log::create([
                'user_id' => $agent->user_id,
                'subject_id' => (string) $shipment->id,
                'subject_type' => Shipment::class,
                'action' => 'shipment.created',
                'description' =>
                    'Agent registered shipment information.',
                'properties' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'carrier' => $shipment->carrier,
                    'tracking_number' => $shipment->tracking_number,
                    'items_count' => count($data['items']),
                ],
                'created_at' => now(),
            ]);

            // Notify active receivers and managers after commit.
            $this->notifications->notifyRoles(
                ['receiver', 'manager'],
                'shipments',
                'New shipment registered',
                "A new shipment for order {$order->order_number} was registered by {$agent->name}.",
                [
                    'receiver' => route('receiver.dashboard'),
                    'manager' => route('manager.dashboard'),
                ],
                $agent->user_id
            );

            return $shipment->load([
                'order',
                'shipmentItems.orderItem',
                'attachments',
            ]);
        });
    }

    /**
     * Convert a quantity to integer thousandths to avoid
     * floating-point comparison errors.
     */
    private function toMilliUnits(mixed $quantity): int
    {
        return (int) round((float) $quantity * 1000);
    }
}