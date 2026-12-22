<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordSetupController;
use App\Http\Controllers\UserSettingsController;

Route::get('/', function () {
    return view('welcome');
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

    Route::controller(UserSettingsController::class)->group(function () {
        Route::get('/settings', 'index')->name('settings.index');

        Route::put('/settings/profile', 'updateProfile')->name('settings.profile.update');

        Route::put('/settings/password', 'updatePassword')->name('settings.password.update');

        Route::put('/settings/preferences', 'updatePreferences')->name('settings.preferences.update');
    });
});