<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\WorkflowNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WorkflowNotificationService
{
    /**
     * Notify active users belonging to the specified roles.
     *
     * The URL may be a single URL or an array of URLs keyed by role.
     */
    public function notifyRoles(
        array $roles,
        string $preference,
        string $title,
        string $message,
        string|array $url,
        ?string $excludeUserId = null
    ): void {
        DB::afterCommit(function () use (
            $roles,
            $preference,
            $title,
            $message,
            $url,
            $excludeUserId
        ) {
            $users = User::query()
                ->where('is_active', true)
                ->whereIn('role', $roles)
                ->when(
                    $excludeUserId,
                    fn ($query) => $query->where(
                        'user_id',
                        '!=',
                        $excludeUserId
                    )
                )
                ->get();

            $this->sendToUsers(
                $users,
                $preference,
                $title,
                $message,
                $url
            );
        });
    }

    /**
     * Notify one specific active user.
     */
    public function notifyUser(
        User $user,
        string $preference,
        string $title,
        string $message,
        string $url
    ): void {
        DB::afterCommit(function () use (
            $user,
            $preference,
            $title,
            $message,
            $url
        ) {
            $activeUser = User::query()
                ->where('user_id', $user->user_id)
                ->where('is_active', true)
                ->first();

            if (!$activeUser) {
                return;
            }

            $this->sendToUsers(
                collect([$activeUser]),
                $preference,
                $title,
                $message,
                $url
            );
        });
    }

    /**
     * Send notifications after checking each user's preferences.
     */
    private function sendToUsers(
        Collection $users,
        string $preference,
        string $title,
        string $message,
        string|array $url
    ): void {
        foreach ($users as $user) {
            $preferences = $user
                ->getOrCreatePreferences()
                ->notifications ?? [];

            // Missing preference keys default to enabled.
            if (!($preferences[$preference] ?? true)) {
                continue;
            }

            // Resolve the appropriate dashboard URL for this user.
            $notificationUrl = is_array($url)
                ? ($url[$user->role] ?? null)
                : $url;

            if (!$notificationUrl) {
                continue;
            }

            $user->notify(
                new WorkflowNotification(
                    $title,
                    $message,
                    $notificationUrl,
                    $preference
                )
            );
        }
    }
}