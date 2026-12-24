<?php

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

/*
| Login, registration, password reset, email verification and two factor routes
| are registered by Laravel Fortify. See config/fortify.php to toggle them, and
| App\Providers\FortifyServiceProvider for the pages they render.
*/

Route::redirect('/', '/login')->name('home');

$authenticated = Features::enabled(Features::emailVerification()) ? ['auth', 'verified'] : ['auth'];

// Account pages, available in both the member and the admin area.
$accountRoutes = function (): void {
    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function (): void {
        Route::get('/', 'edit')->name('edit')->middleware(PermissionMiddleware::using(PermissionName::ProfileView));
        Route::put('/', 'update')->name('update')->middleware(PermissionMiddleware::using(PermissionName::ProfileEdit));
        Route::put('/password', 'updatePassword')->name('password')->middleware([PermissionMiddleware::using(PermissionName::ProfileEdit), 'throttle:6,1']);
    });

    if (Features::enabled(Features::twoFactorAuthentication())) {
        Route::get('/profile/two-factor', TwoFactorController::class)
            ->name('profile.two-factor')
            ->middleware([PermissionMiddleware::using(PermissionName::ProfileEdit), 'password.confirm']);
    }

    Route::get('/sessions', [SessionController::class, 'index'])
        ->name('sessions.index')
        ->middleware(PermissionMiddleware::using(PermissionName::SessionsView));
};

Route::middleware($authenticated)->group(function () use ($accountRoutes): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    $accountRoutes();

    Route::controller(SessionController::class)
        ->middleware([PermissionMiddleware::using(PermissionName::SessionsRevoke), 'throttle:6,1'])
        ->group(function (): void {
            Route::delete('/sessions', 'destroyOthers')->name('sessions.destroy-others');
            Route::delete('/sessions/{session}', 'destroy')->name('sessions.destroy');
        });
});

Route::middleware([...$authenticated, PermissionMiddleware::using(PermissionName::DashboardAdmin)])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () use ($accountRoutes): void {
        Route::redirect('/', '/admin/dashboard');
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        // Access is checked by App\Policies\UserPolicy.
        Route::resource('users', UserController::class)->except('show');

        $accountRoutes();

        Route::middleware(RoleMiddleware::using(RoleName::SuperAdmin))->group(function (): void {
            Route::resource('roles', RoleController::class)->except('show');
            Route::resource('permissions', PermissionController::class)->only(['index', 'create', 'store', 'destroy']);
            Route::put('/permissions/{permission}/roles/{role}', [PermissionController::class, 'toggle'])->name('permissions.toggle');
        });
    });

// Keeps the session available on the 404 page.
Route::fallback(fn () => abort(404));
