<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\Shipment_item;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function createShipment(User $agent, array $data): Shipment
    {
        return DB::transaction(function () use ($agent, $data) {

            // Lock the order to prevent simultaneous over-shipping.
            $order = Order::query()
                ->where('id', $data['order_id'])
                ->where('agent_id', $agent->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'active') {
                throw ValidationException::withMessages([
                    'order_id' => 'Shipments cannot be registered for a cancelled order.',
                ]);
            }

            // Lock the order items while checking available quantities.
            $orderItems = $order->orderItems()
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if (empty($data['items'])) {
                throw ValidationException::withMessages([
                    'items' => 'Select at least one item for this shipment.',
                ]);
            }

            $selectedIds = array_column($data['items'], 'order_item_id');

            if (count($selectedIds) !== count(array_unique($selectedIds))) {
                throw ValidationException::withMessages([
                    'items' => 'An order item cannot appear more than once in a shipment.',
                ]);
            }

            $shipmentItems = [];

            foreach ($data['items'] as $itemData) {
                $orderItem = $orderItems->get($itemData['order_item_id']);

                if (!$orderItem) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected items do not belong to this order.',
                    ]);
                }

                $requested = $this->toMilliUnits($itemData['quantity']);
                $ordered = $this->toMilliUnits($orderItem->quantity);

                // Sum quantities already allocated to previous shipments.
                $alreadyShipped = $orderItem->shipmentItems()->sum('quantity');

                $alreadyShipped = $this->toMilliUnits($alreadyShipped);

                $remaining = $ordered - $alreadyShipped;

                if ($requested <= 0 || $requested > $remaining) {
                    throw ValidationException::withMessages([
                        'items' => "The shipment quantity for {$orderItem->item_name} exceeds the remaining available quantity.",
                    ]);
                }

                $shipmentItems[] = [
                    'order_item_id' => $orderItem->id,
                    'quantity' => $itemData['quantity'],
                ];
            }

            // Tracking information is optional at registration.
            $shipment = Shipment::create([
                'order_id' => $order->id,
                'carrier' => $data['carrier'],
                'tracking_number' => $data['tracking_number'] ?? null,
                'shipment_date' => $data['shipment_date'],
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'tracking_url' => $data['tracking_url'] ?? null,
                'carrier_status' => $data['carrier_status'] ?? null,
                'status' => !empty($data['tracking_number'])
                    ? 'in_transit'
                    : 'awaiting_shipment_info',
            ]);

            foreach ($shipmentItems as $item) {
                Shipment_item::create([
                    'shipment_id' => $shipment->id,
                    'order_item_id' => $item['order_item_id'],
                    'quantity' => $item['quantity'],
                ]);
            }

            // Record the shipment registration in the audit log.
            \App\Models\Activity_log::create([
                'user_id' => $agent->user_id,
                'subject_id' => (string) $shipment->getKey(),
                'subject_type' => Shipment::class,
                'action' => 'shipment_registered',
                'description' => "Shipment registered for order {$order->order_number}.",
                'properties' => [
                    'order_id' => $order->id,
                    'tracking_number' => $shipment->tracking_number,
                    'items_count' => count($shipmentItems),
                ],
                'created_at' => now(),
            ]);

            return $shipment->load([
                'order',
                'shipmentItems.orderItem',
                'attachments',
            ]);
        });
    }

    /**
     * Convert a decimal quantity into integer thousandths
     * to avoid floating-point comparison errors.
     */
    private function toMilliUnits($value): int
    {
        $value = (string) $value;

        if (!preg_match('/^\d+(?:\.\d{1,3})?$/', $value)) {
            throw ValidationException::withMessages([
                'items' => 'A shipment quantity has an invalid format.',
            ]);
        }

        [$whole, $fraction] = array_pad(
            explode('.', $value, 2),
            2,
            ''
        );

        return ((int) $whole * 1000)
            + (int) str_pad($fraction, 3, '0');
    }
}
