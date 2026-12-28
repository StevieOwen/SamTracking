<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordSetupController;
use App\Http\Controllers\UserSettingsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\DiscrepancyController;
use App\Http\Controllers\ReceiverController;
use App\Http\Controllers\ReceiptConfirmationController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\NotificationController;


Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();

        return match ($user->role) {
            'admin'                           => redirect()->route('admin.dashboard'),
            'agent'                         => redirect()->route('agent.dashboard'),
            'receiver'                         => redirect()->route('receiver.dashboard'),
            
        };
    }

    return redirect()->route('login');
});


Route::controller(AuthController::class)->group(function () {
    Route::get('login','login')->name('login');
    Route::post('login','handleLogin')->name('login.store');
    Route::post('logout','logout')->name('logout');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('admin/dashboard','dashboard')->name('admin.dashboard');
        Route::get('admin/users','index')->name('admin.index');
        Route::post('admin/users/store','store')->name('admin.store');
        Route::patch('admin/users/{user}','update')->name('admin.update_user');
        Route::patch('admin/users/{user}/activate','activate')->name('admin.activate_user');
        Route::patch('admin/users/{user}/deactivate','deactivate')->name('admin.deactivate_user');
        Route::post('admin/users/{user}/resend-invitation','resendInvitation')->name('admin.resend_invitation');

        Route::get('admin/logs','logs')->name('admin.logs');
        Route::get('admin/notifications','notifications')->name('admin.notifications');
        Route::post('admin/notifications/{notification}/read','markNotificationAsRead')->name('admin.notifications.read');
        Route::post('admin/notifications/read-all','markAllNotificationsAsRead')->name('admin.notifications.read_all');
        Route::get('admin/settings','settings')->name('admin.settings');
        Route::put('admin/settings','updateSettings')->name('admin.settings.update');

        });
});

Route::controller(PasswordSetupController::class)->group(function(){
    Route::get('password/reset/{token}', 'show')->name('password.reset');
    Route::post('password/reset', 'update')->name('password.update');
});

Route::middleware(['auth'])->group(function () {

    Route::controller(NotificationController::class)->group(function () {
       Route::get('/notifications', 'index')->name('notifications.index');
        Route::post('/notifications/{notification}/read', 'markAsRead')
            ->name('notifications.read');
        Route::post('/notifications/read-all', 'markAllAsRead')
            ->name('notifications.read-all');
    });

    //personnal shared settings

    Route::controller(UserSettingsController::class)->group(function () {
        Route::get('/settings', 'index')->name('settings.index');

        Route::put('/settings/profile', 'updateProfile')->name('settings.profile.update');

        Route::put('/settings/password', 'updatePassword')->name('settings.password.update');

        Route::put('/settings/preferences', 'updatePreferences')->name('settings.preferences.update');
    });

    // AGENT
    Route::middleware(['role:agent'])->group(function () {
        Route::controller(AgentController::class)->group(function () {
            Route::get('agent/dashboard','dashboard')->name('agent.dashboard');
        });

        // Orders
        Route::controller(OrderController::class)->group(function () {
            Route::get('/orders', 'index')->name('agent.orders.index');
            Route::get('/orders/create', 'create')->name('agent.orders.create');
            Route::post('/orders', 'store')->name('agent.orders.store');
            Route::get('/orders/{order}', 'show')->name('agent.orders.show');
            Route::put('/orders/{order}', 'update')->name('agent.orders.update');
            Route::patch('/orders/{order}/cancel', 'cancel')->name('agent.orders.cancel');
        });

        // Shipments
        Route::controller(ShipmentController::class)->group(function () {
            Route::get('/shipments', 'index')->name('agent.shipments.index');
            Route::post('/shipments', 'store')->name('agent.shipments.store');
            Route::get('/shipments/{shipment}', 'show')->name('agent.shipments.show');
        });

        // Discrepancies assigned to the agent
        Route::controller(DiscrepancyController::class)->group(function () {
            Route::get('/discrepancies', 'agentIndex')
                ->name('agent.discrepancies.index');

            Route::get('/discrepancies/{discrepancy}', 'show')
                ->name('agent.discrepancies.show');

            Route::post('/discrepancies/{discrepancy}/respond', 'respond')
                ->name('agent.discrepancies.respond');
        });
    });

    // FRANCE RECEIVER
    Route::middleware(['role:receiver'])->group(function () {
        Route::controller(ReceiverController::class)->group(function () {
            Route::get('receiver/dashboard','dashboard')->name('receiver.dashboard');
        });

        Route::controller(ReceiptConfirmationController::class)->group(function () {
            Route::get('/receptions', 'franceIndex')
                ->name('receiver.receptions.index');

            Route::post('/shipments/{shipment}/france-reception', 'confirmFrance')
                ->name('receiver.receptions.confirm');
        });

        Route::controller(DiscrepancyController::class)->group(function () {
            Route::post('/shipments/{shipment}/discrepancies', 'store')
                ->name('receiver.discrepancies.store');
        });
    });

    // MANAGER
    Route::middleware(['role:manager'])->group(function () {
        Route::controller(ManagerController::class)->group(function () {
            Route::get('manager/dashboard','dashboard')->name('manager.dashboard');
        });

        Route::controller(ShipmentController::class)->group(function () {
            Route::get('/manager/shipments', 'managerIndex')
                ->name('manager.shipments.index');
        });

        Route::controller(ReceiptConfirmationController::class)->group(function () {
            Route::post('/shipments/{shipment}/cameroon-reception', 'confirmCameroon')
                ->name('manager.receptions.confirm');
        });

        Route::controller(DiscrepancyController::class)->group(function () {
            Route::get('/manager/discrepancies', 'managerIndex')
                ->name('manager.discrepancies.index');

            Route::post('/discrepancies/{discrepancy}/assign', 'assign')
                ->name('manager.discrepancies.assign');

            Route::post('/discrepancies/{discrepancy}/resolve', 'resolve')
                ->name('manager.discrepancies.resolve');

            Route::post('/discrepancies/{discrepancy}/close', 'close')
                ->name('manager.discrepancies.close');
        });
    });
});


Route::get('/__pwa-check', function () {
    $files = [
        'icon-192' => public_path('icons/icon-192.png'),
        'icon-512' => public_path('icons/icon-512.png'),
        'icon-svg' => public_path('icons/icon.svg'),
    ];

    $results = [];

    foreach ($files as $name => $path) {
        $results[$name] = [
            'path' => $path,
            'exists' => file_exists($path),
            'readable' => is_readable($path),
            'size' => file_exists($path) ? filesize($path) : null,
        ];
    }

    return response()->json($results);
});