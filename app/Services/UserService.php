<?php

namespace App\Services;

use App\Models\Activity_log;
use App\Models\User;
use App\Notifications\AccountCreatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use RuntimeException;
use Throwable;

class UserService
{
    /**
     * Create a user and record the action performed by the administrator.
     */
    public function createUser(User $actor, array $data): User
    {
        $user = DB::transaction(function () use ($actor, $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'password' => $data['password'],
                'is_active' => $data['is_active'] ?? true,
                'must_change_password' => true,
            ]);

            $this->log(
                actor: $actor,
                subject: $user,
                action: 'user.created',
                description: "Created the {$user->role} account for {$user->name}.",
                properties: [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                ]
            );

            return $user;
        });

        // Send the password setup invitation after the database transaction.
        try {
            $token = Password::broker()->createToken($user);

            $user->notify(new AccountCreatedNotification($token));
        } catch (Throwable $exception) {
            Log::error('Account invitation email failed.', [
                'user_id' => $user->user_id,
                'created_by' => $actor->user_id,
                'error' => $exception->getMessage(),
            ]);

            $this->log(
                actor: $actor,
                subject: $user,
                action: 'user.invitation_failed',
                description: "The password setup invitation could not be sent to {$user->email}.",
                properties: [
                    'email' => $user->email,
                    'reason' => 'Notification delivery failed',
                ]
            );

            throw $exception;
        }

        return $user;
    }

    /**
     * Update a user's profile and record changes without logging passwords.
     */
    public function updateUser(
        User $actor,
        User $user,
        array $data
    ): User {
        return DB::transaction(function () use ($actor, $user, $data) {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($user->user_id);

            $before = [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ];

            $updates = [];

            foreach (['name', 'email', 'role'] as $field) {
                if (array_key_exists($field, $data)) {
                    $updates[$field] = $data[$field];
                }
            }

            if (!empty($data['password'])) {
                // The User model's hashed cast handles password hashing.
                $updates['password'] = $data['password'];
            }

            $user->fill($updates);

            $changed = [];

            foreach (['name', 'email', 'role'] as $field) {
                if ($user->isDirty($field)) {
                    $changed[$field] = [
                        'old' => $before[$field],
                        'new' => $user->{$field},
                    ];
                }
            }

            if ($user->isDirty()) {
                $user->save();
            }

            if (!empty($changed)) {
                $this->log(
                    actor: $actor,
                    subject: $user,
                    action: 'user.updated',
                    description: "Updated the account details for {$user->name}.",
                    properties: $changed
                );
            }

            if (isset($changed['role'])) {
                $this->log(
                    actor: $actor,
                    subject: $user,
                    action: 'user.role_changed',
                    description: "Changed {$user->name}'s role from {$changed['role']['old']} to {$changed['role']['new']}.",
                    properties: [
                        'role' => $changed['role'],
                    ]
                );
            }

            return $user->refresh();
        });
    }

    /**
     * Activate a user account.
     */
    public function activateUser(User $actor, User $user): User
    {
        return $this->changeActivationStatus($actor, $user, true);
    }

    /**
     * Deactivate a user account.
     */
    public function deactivateUser(User $actor, User $user): User
    {
        return $this->changeActivationStatus($actor, $user, false);
    }

    /**
     * Shared activation/deactivation implementation.
     */
    private function changeActivationStatus(
        User $actor,
        User $user,
        bool $active
    ): User {
        return DB::transaction(function () use ($actor, $user, $active) {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($user->user_id);

            $oldStatus = (bool) $user->is_active;

            // Do not create duplicate audit events for unchanged status.
            if ($oldStatus === $active) {
                return $user;
            }

            $user->update([
                'is_active' => $active,
            ]);

            $action = $active
                ? 'user.activated'
                : 'user.deactivated';

            $description = $active
                ? "Activated the account for {$user->name}."
                : "Deactivated the account for {$user->name}.";

            $this->log(
                actor: $actor,
                subject: $user,
                action: $action,
                description: $description,
                properties: [
                    'is_active' => [
                        'old' => $oldStatus,
                        'new' => $active,
                    ],
                ]
            );

            return $user->refresh();
        });
    }

    /**
     * Generate and send a fresh password setup invitation.
     */
    public function resendInvitation(User $actor, User $user): void
    {
        if (!$user->must_change_password) {
            throw new RuntimeException(
                'This user has already completed password setup.'
            );
        }

        try {
            $token = Password::broker()->createToken($user);

            $user->notify(new AccountCreatedNotification($token));

            $this->log(
                actor: $actor,
                subject: $user,
                action: 'user.invitation_resent',
                description: "Resent the password setup invitation to {$user->email}.",
                properties: [
                    'email' => $user->email,
                    'result' => 'sent',
                ]
            );
        } catch (Throwable $exception) {
            Log::error('Password setup invitation resend failed.', [
                'user_id' => $user->user_id,
                'sent_by' => $actor->user_id,
                'error' => $exception->getMessage(),
            ]);

            $this->log(
                actor: $actor,
                subject: $user,
                action: 'user.invitation_resend_failed',
                description: "Failed to resend the password setup invitation to {$user->email}.",
                properties: [
                    'email' => $user->email,
                    'result' => 'failed',
                    'reason' => 'Notification delivery failed',
                ]
            );

            throw $exception;
        }
    }

    /**
     * Write a consistent activity log entry.
     */
    private function log(
        User $actor,
        User $subject,
        string $action,
        string $description,
        array $properties = []
    ): void {
        Activity_log::create([
            'user_id' => $actor->user_id,
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
            'created_at' => now(),
        ]);
    }
}