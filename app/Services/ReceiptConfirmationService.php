<?php

namespace App\Services;

use App\Models\Activity_log;
use App\Models\Receipt_confirmation;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReceiptConfirmationService
{
    public function __construct(
        protected DiscrepancyService $discrepancyService,
        protected WorkflowNotificationService $notifications
    ) {
    }

    /**
     * France receiver confirms physical reception of a shipment.
     */
    public function confirmFrance(
        Shipment $shipment,
        User $receiver,
        array $data
    ): Receipt_confirmation {
        if ($receiver->role !== 'receiver') {
            throw new AuthorizationException(
                'Only the France receiver can confirm France reception.'
            );
        }

        return DB::transaction(function () use (
            $shipment,
            $receiver,
            $data
        ) {
            $shipment = Shipment::query()
                ->with('order')
                ->lockForUpdate()
                ->findOrFail($shipment->id);

            if ($shipment->status === 'received_in_cameroon') {
                throw ValidationException::withMessages([
                    'shipment' =>
                        'France reception cannot be changed after final Cameroon reception.',
                ]);
            }

            $alreadyConfirmed = $shipment->receipts()
                ->where('stage', 'france')
                ->where('result', 'received')
                ->exists();

            if ($alreadyConfirmed) {
                throw ValidationException::withMessages([
                    'shipment' =>
                        'Successful France reception has already been recorded for this shipment.',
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

            if (in_array(
                $data['result'],
                ['received', 'received_with_exception'],
                true
            )) {
                $shipment->update([
                    'status' => 'received_in_france',
                ]);
            }

            // Report a discrepancy when reception has exceptions.
            if ($data['result'] === 'received_with_exception') {
                $this->discrepancyService->reportDiscrepancy(
                    $shipment,
                    $receiver,
                    [
                        'type' => $data['discrepancy_type'],
                        'description' =>
                            $data['discrepancy_description'],
                    ]
                );
            }

            // Record audit activity.
            Activity_log::create([
                'user_id' => $receiver->user_id,
                'subject_id' => (string) $confirmation->id,
                'subject_type' => Receipt_confirmation::class,
                'action' => 'receipt.france_confirmed',
                'description' =>
                    'France receiver recorded a shipment reception result.',
                'properties' => [
                    'shipment_id' => $shipment->id,
                    'result' => $confirmation->result,
                    'notes' => $confirmation->notes,
                ],
                'created_at' => now(),
            ]);

            // Notify the agent responsible for the order.
            $shipment->loadMissing('order.agent');

            $agent = $shipment->order?->agent;

            if ($agent) {
                $this->notifications->notifyUser(
                    $agent,
                    'handover',
                    'France reception recorded',
                    "The France receiver recorded the reception result for shipment #{$shipment->id}: {$confirmation->result}.",
                    route('agent.shipments.index')
                );
            }

            // Notify active managers.
            $this->notifications->notifyRoles(
                ['manager'],
                'handover',
                'France reception recorded',
                "France reception was recorded for shipment #{$shipment->id}.",
                route('manager.dashboard'),
                $receiver->user_id
            );

            return $confirmation->load([
                'shipment',
                'confirmer',
            ]);
        });
    }
}