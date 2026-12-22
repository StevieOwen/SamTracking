<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Activity_log;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;
use RuntimeException;
use App\Models\AppSetting;

class AdminController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Display all users.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    /**
     * Create a new user.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => [
                'required',
                Rule::in(['agent', 'receiver', 'manager', 'admin']),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        try {
            $this->userService->createUser(
                $request->user(),
                $data
            );
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.index')
                ->with(
                    'warning',
                    'The account may have been created, but the invitation email could not be sent. Check the email configuration and logs.'
                );
        }

        return redirect()
            ->route('admin.index')
            ->with(
                'success',
                'User created successfully. The password-change email has been sent.'
            );
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore(
                    $user->user_id,
                    'user_id'
                ),
            ],
            'role' => [
                'sometimes',
                'required',
                Rule::in(['agent', 'receiver', 'manager', 'admin']),
            ],
            'password' => [
                'sometimes',
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $this->userService->updateUser(
            $request->user(),
            $user,
            $data
        );

        return redirect()
            ->route('admin.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Activate a user account.
     */
    public function activate(Request $request, User $user)
    {
        $this->userService->activateUser(
            $request->user(),
            $user
        );

        return redirect()
            ->route('admin.index')
            ->with('success', 'User account activated successfully.');
    }

    /**
     * Deactivate a user account.
     */
    public function deactivate(Request $request, User $user)
    {
        $this->userService->deactivateUser(
            $request->user(),
            $user
        );

        return redirect()
            ->route('admin.index')
            ->with('success', 'User account deactivated successfully.');
    }

    public function resendInvitation(Request $request, User $user)
    {
        if (!$user->must_change_password) {
            return redirect()
                ->route('admin.index')
                ->with('warning', 'This user has already completed password setup.');
        }

        try {
            $this->userService->resendInvitation($request->user(), $user);

            return redirect()
                ->route('admin.index')
                ->with('success', 'A new password setup invitation has been sent.');
        } catch (Throwable $exception) {
            return redirect()
                ->route('admin.index')
                ->with('error', 'The invitation could not be sent. Please check your email configuration and try again.');
        }
    }

    public function logs()
    {
        $logs = Activity_log::with(['user', 'subject'])
            ->latest('created_at')
            ->paginate(10);

        return view('admin.logs', compact('logs'));
    }

    public function notifications(){
        $notifications = auth()->user()
        ->notifications()
        ->latest()
        ->paginate(10);

        $unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('admin.notifications', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Mark one notification as read.
     */
    public function markNotificationAsRead(string $notificationId)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $notificationId)
            ->firstOrFail();

        $notification->markAsRead();

        return redirect()
            ->route('admin.notifications')
            ->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('admin.notifications')
            ->with('success', 'All notifications marked as read.');
    }

    /**
    * Display application settings.
    */
    public function settings()
    {
    $defaults = [
    'app_name' => 'SAMTRACKING',
    'timezone' => 'Africa/Kigali',
    'date_format' => 'd/m/Y',

    'new_users_active' => '1',

    'password_min_length' => '8',
    'password_complexity' => '1',

    'notify_new_orders' => '1',
    'notify_shipments' => '1',
    'notify_discrepancies' => '1',
    'notify_handover' => '1',

    'audit_retention_days' => '365',
    ];

    $savedSettings = AppSetting::pluck('value', 'key')->toArray();

    $settings = array_merge($defaults, $savedSettings);

    return view('admin.settings', compact('settings'));
    }

    /**
    * Save application settings.
    */
    public function updateSettings(Request $request)
    {
    $data = $request->validate([
    'app_name' => ['required', 'string', 'max:100'],
    'timezone' => ['required', 'timezone'],
    'date_format' => [
    'required',
    Rule::in(['d/m/Y', 'm/d/Y', 'Y-m-d']),
    ],

    'new_users_active' => ['nullable', 'boolean'],

    'password_min_length' => [
    'required',
    'integer',
    'min:8',
    'max:64',
    ],
    'password_complexity' => ['nullable', 'boolean'],

    'notify_new_orders' => ['nullable', 'boolean'],
    'notify_shipments' => ['nullable', 'boolean'],
    'notify_discrepancies' => ['nullable', 'boolean'],
    'notify_handover' => ['nullable', 'boolean'],

    'audit_retention_days' => [
    'required',
    'integer',
    'min:365',
    'max:3650',
    ],
    ]);

    $groups = [
    'app_name' => 'general',
    'timezone' => 'general',
    'date_format' => 'general',

    'new_users_active' => 'access',

    'password_min_length' => 'security',
    'password_complexity' => 'security',

    'notify_new_orders' => 'notifications',
    'notify_shipments' => 'notifications',
    'notify_discrepancies' => 'notifications',
    'notify_handover' => 'notifications',

    'audit_retention_days' => 'audit',
    ];

    foreach ([
    'new_users_active',
    'password_complexity',
    'notify_new_orders',
    'notify_shipments',
    'notify_discrepancies',
    'notify_handover',
    ] as $checkbox) {
    $data[$checkbox] = $request->boolean($checkbox) ? '1' : '0';
    }

    foreach ($data as $key => $value) {
    AppSetting::updateOrCreate(
    ['key' => $key],
    [
    'group' => $groups[$key],
    'value' => (string) $value,
    ]
    );
    }

    return redirect()
    ->route('admin.settings')
    ->with('success', 'Application settings updated successfully.');
    }
}
