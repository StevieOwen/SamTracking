<?php

namespace App\Services;

use App\Models\Activity_log;
use App\Models\Discrepancy;
use App\Models\Receipt_confirmation;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReceiptConfirmationService
{
    public function __construct(
        protected DiscrepancyService $discrepancyService
    ) {}

    public function confirmFrance(
        Shipment $shipment,
        User $receiver,
        array $data
    ): Receipt_confirmation {
        if ($receiver->role !== 'receiver') {
            abort(403);
        }

        return DB::transaction(function () use ($shipment, $receiver, $data) {
            $shipment = Shipment::query()
                ->lockForUpdate()
                ->findOrFail($shipment->getKey());

            if ($shipment->status === 'received_in_cameroon') {
                throw ValidationException::withMessages([
                    'result' => 'This shipment has already been received in Cameroon.',
                ]);
            }

            $alreadyConfirmed = $shipment->receipts()
                ->where('stage', 'france')
                ->whereIn('result', ['received', 'received_with_exception'])
                ->exists();

            if ($alreadyConfirmed) {
                throw ValidationException::withMessages([
                    'result' => 'France reception has already been successfully confirmed.',
                ]);
            }

            $confirmation = Receipt_confirmation::create([
                'shipment_id' => $shipment->id,
                'confirmed_by' => $receiver->user_id,
                'stage' => 'france',
                'result' => $data['result'],
                'confirmed_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            if (in_array($data['result'], [
                'received',
                'received_with_exception',
            ], true)) {
                $shipment->update([
                    'status' => 'received_in_france',
                ]);
            }

            if ($data['result'] === 'received_with_exception') {
                $discrepancy = $this->discrepancyService->reportDiscrepancy(
                    $shipment,
                    $receiver,
                    [
                        'type' => $data['discrepancy_type'],
                        'description' => $data['discrepancy_description'],
                    ]
                );
            }

            Activity_log::create([
                'user_id' => $receiver->user_id,
                'subject_id' => (string) $confirmation->getKey(),
                'subject_type' => Receipt_confirmation::class,
                'action' => 'france_reception_confirmed',
                'description' => 'France reception result: '
                    . str_replace('_', ' ', $data['result'])
                    . ($data['result'] === 'received_with_exception'
                        ? ". Discrepancy #{$discrepancy->id} created."
                        : '.'),
                'properties' => [
                    'shipment_id' => $shipment->id,
                    'order_id' => $shipment->order_id,
                    'result' => $data['result'],
                ],
                'created_at' => now(),
            ]);

            return $confirmation->load(['shipment', 'confirmer']);
        });
    }
}
