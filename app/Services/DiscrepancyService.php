<?php

namespace App\Services;

use App\Models\Activity_log;
use App\Models\Discrepancy;
use App\Models\Discrepancy_assignment;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DiscrepancyService
{
    public function __construct(
        protected WorkflowNotificationService $notifications
    ) {
    }

    /**
     * France receiver reports a discrepancy against a shipment.
     */
    public function reportDiscrepancy(
        Shipment $shipment,
        User $receiver,
        array $data
    ): Discrepancy {
        if ($receiver->role !== 'receiver') {
            throw new AuthorizationException(
                'Only the France receiver can report this discrepancy.'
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
                        'A discrepancy cannot be reported after final Cameroon reception.',
                ]);
            }

            $agentId = $shipment->order?->agent_id;

            $discrepancy = Discrepancy::create([
                'shipment_id' => $shipment->id,
                'reported_by' => $receiver->user_id,
                'assigned_to' => $agentId,
                'type' => $data['type'],
                'description' => $data['description'],
                'resolution' => null,
                'status' => 'open',
                'resolved_at' => null,
                'resolved_by' => null,
                'stage' => 'france',
                'closed_by' => null,
            ]);

            // Record the initial assignment in the assignment history.
            if ($agentId) {
                Discrepancy_assignment::create([
                    'discrepancy_id' => $discrepancy->id,
                    'assigned_to' => $agentId,
                    'assigned_by' => $receiver->user_id,
                    'reason' =>
                        'Automatically assigned to the agent responsible for the order.',
                    'assigned_at' => now(),
                ]);

                $assignedAgent = User::query()
                    ->where('user_id', $agentId)
                    ->first();

                if ($assignedAgent) {
                    $this->notifications->notifyUser(
                        $assignedAgent,
                        'discrepancies',
                        'New discrepancy assigned',
                        "A discrepancy was reported for shipment #{$shipment->id}. Please review it.",
                        route('agent.discrepancies.index')
                    );
                }
            }

            $this->log(
                $receiver,
                $discrepancy,
                'discrepancy_reported',
                'A discrepancy was reported by the France receiver.',
                [
                    'type' => $data['type'],
                    'stage' => 'france',
                    'assigned_to' => $agentId,
                ]
            );

            $this->notifications->notifyRoles(
                ['manager'],
                'discrepancies',
                'New discrepancy reported',
                "A new discrepancy was reported for shipment #{$shipment->id}.",
                route('manager.discrepancies.index'),
                $receiver->user_id
            );

            return $discrepancy->load([
                'shipment.order',
                'reporter',
                'assignee',
                'assignments',
            ]);
        });
    }

    /**
     * Assigned agent responds to a discrepancy.
     *
     * The response is stored in the activity log because the existing
     * discrepancies table has no separate response column.
     */
    public function respondToDiscrepancy(
        Discrepancy $discrepancy,
        User $agent,
        string $response
    ): Discrepancy {
        if ($agent->role !== 'agent') {
            throw new AuthorizationException(
                'Only an agent can respond to this discrepancy.'
            );
        }

        return DB::transaction(function () use (
            $discrepancy,
            $agent,
            $response
        ) {
            $discrepancy = Discrepancy::query()
                ->lockForUpdate()
                ->findOrFail($discrepancy->id);

            if ($discrepancy->assigned_to !== $agent->user_id) {
                throw new AuthorizationException(
                    'You are not assigned to this discrepancy.'
                );
            }

            if (!in_array(
                $discrepancy->status,
                ['open', 'investigating'],
                true
            )) {
                throw ValidationException::withMessages([
                    'response' =>
                        'This discrepancy is no longer accepting responses.',
                ]);
            }

            $discrepancy->update([
                'status' => 'investigating',
            ]);

            $this->log(
                $agent,
                $discrepancy,
                'discrepancy_agent_response',
                'The responsible agent submitted a response.',
                [
                    'response' => $response,
                ]
            );

            $this->notifications->notifyRoles(
                ['manager'],
                'discrepancies',
                'Agent responded to discrepancy',
                "The assigned agent responded to discrepancy #{$discrepancy->id}.",
                route('manager.discrepancies.index'),
                $agent->user_id
            );

            return $discrepancy->load([
                'shipment.order',
                'reporter',
                'assignee',
            ]);
        });
    }

    /**
     * Manager assigns or reassigns a discrepancy to an active agent.
     */
    public function assignDiscrepancy(
        Discrepancy $discrepancy,
        User $manager,
        User $targetAgent,
        string $reason
    ): Discrepancy {
        if ($manager->role !== 'manager') {
            throw new AuthorizationException(
                'Only a manager can assign discrepancies.'
            );
        }

        if (
            $targetAgent->role !== 'agent'
            || !$targetAgent->is_active
        ) {
            throw ValidationException::withMessages([
                'assigned_to' => 'Select an active agent.',
            ]);
        }

        return DB::transaction(function () use (
            $discrepancy,
            $manager,
            $targetAgent,
            $reason
        ) {
            $discrepancy = Discrepancy::query()
                ->lockForUpdate()
                ->findOrFail($discrepancy->id);

            if (in_array(
                $discrepancy->status,
                ['resolved', 'closed'],
                true
            )) {
                throw ValidationException::withMessages([
                    'assigned_to' =>
                        'A resolved or closed discrepancy cannot be reassigned.',
                ]);
            }

            $previousAssignee = $discrepancy->assigned_to;

            $discrepancy->update([
                'assigned_to' => $targetAgent->user_id,
                'status' => 'investigating',
            ]);

            Discrepancy_assignment::create([
                'discrepancy_id' => $discrepancy->id,
                'assigned_to' => $targetAgent->user_id,
                'assigned_by' => $manager->user_id,
                'reason' => $reason,
                'assigned_at' => now(),
            ]);

            $this->log(
                $manager,
                $discrepancy,
                'discrepancy_assigned',
                'The manager assigned or reassigned the discrepancy.',
                [
                    'previous_assignee' => $previousAssignee,
                    'new_assignee' => $targetAgent->user_id,
                    'reason' => $reason,
                ]
            );

            $this->notifications->notifyUser(
                $targetAgent,
                'discrepancies',
                'Discrepancy assigned to you',
                "You have been assigned discrepancy #{$discrepancy->id}. Reason: {$reason}",
                route('agent.discrepancies.index')
            );

            return $discrepancy->load([
                'shipment.order',
                'reporter',
                'assignee',
                'assignments',
            ]);
        });
    }

    /**
     * Manager records the final resolution of a discrepancy.
     */
    public function resolveDiscrepancy(
        Discrepancy $discrepancy,
        User $manager,
        string $resolution
    ): Discrepancy {
        if ($manager->role !== 'manager') {
            throw new AuthorizationException(
                'Only a manager can resolve discrepancies.'
            );
        }

        return DB::transaction(function () use (
            $discrepancy,
            $manager,
            $resolution
        ) {
            $discrepancy = Discrepancy::query()
                ->lockForUpdate()
                ->findOrFail($discrepancy->id);

            if (!in_array(
                $discrepancy->status,
                ['open', 'investigating'],
                true
            )) {
                throw ValidationException::withMessages([
                    'resolution' =>
                        'Only open or investigating discrepancies can be resolved.',
                ]);
            }

            $discrepancy->update([
                'resolution' => $resolution,
                'status' => 'resolved',
                'resolved_at' => now(),
                'resolved_by' => $manager->user_id,
            ]);

            $this->log(
                $manager,
                $discrepancy,
                'discrepancy_resolved',
                'The manager resolved the discrepancy.',
                [
                    'resolution' => $resolution,
                ]
            );

            if ($discrepancy->assigned_to) {
                $assignedAgent = User::query()
                    ->where('user_id', $discrepancy->assigned_to)
                    ->first();

                if ($assignedAgent) {
                    $this->notifications->notifyUser(
                        $assignedAgent,
                        'discrepancies',
                        'Discrepancy resolved',
                        "Discrepancy #{$discrepancy->id} has been resolved by the manager.",
                        route('agent.discrepancies.index')
                    );
                }
            }

            return $discrepancy->load([
                'shipment.order',
                'reporter',
                'assignee',
                'resolver',
            ]);
        });
    }

    /**
     * Manager closes a discrepancy, including when the responsible
     * agent is unavailable.
     */
    public function closeDiscrepancy(
        Discrepancy $discrepancy,
        User $manager,
        string $reason
    ): Discrepancy {
        if ($manager->role !== 'manager') {
            throw new AuthorizationException(
                'Only a manager can close discrepancies.'
            );
        }

        return DB::transaction(function () use (
            $discrepancy,
            $manager,
            $reason
        ) {
            $discrepancy = Discrepancy::query()
                ->lockForUpdate()
                ->findOrFail($discrepancy->id);

            if ($discrepancy->status === 'closed') {
                throw ValidationException::withMessages([
                    'reason' =>
                        'This discrepancy is already closed.',
                ]);
            }

            // Preserve an existing resolution when closing an already
            // resolved discrepancy. Otherwise record the manager's reason.
            $finalResolution = $discrepancy->resolution
                ? $discrepancy->resolution
                    . "\n\nClosure note: "
                    . $reason
                : $reason;

            $discrepancy->update([
                'resolution' => $finalResolution,
                'status' => 'closed',
                'resolved_at' =>
                    $discrepancy->resolved_at ?? now(),
                'closed_by' => $manager->user_id,
            ]);

            $this->log(
                $manager,
                $discrepancy,
                'discrepancy_closed',
                'The manager closed the discrepancy.',
                [
                    'closure_reason' => $reason,
                ]
            );

            if ($discrepancy->assigned_to) {
                $assignedAgent = User::query()
                    ->where('user_id', $discrepancy->assigned_to)
                    ->first();

                if ($assignedAgent) {
                    $this->notifications->notifyUser(
                        $assignedAgent,
                        'discrepancies',
                        'Discrepancy closed',
                        "Discrepancy #{$discrepancy->id} has been closed by the manager.",
                        route('agent.discrepancies.index')
                    );
                }
            }

            return $discrepancy->load([
                'shipment.order',
                'reporter',
                'assignee',
                'closer',
            ]);
        });
    }

    /**
     * Write audit events explicitly.
     *
     * activity_logs.subject_id is VARCHAR while discrepancy IDs are integers.
     */
    private function log(
        User $user,
        Discrepancy $discrepancy,
        string $action,
        string $description,
        array $properties = []
    ): void {
        Activity_log::create([
            'user_id' => $user->user_id,
            'subject_id' => (string) $discrepancy->getKey(),
            'subject_type' => Discrepancy::class,
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
            'created_at' => now(),
        ]);
    }
}