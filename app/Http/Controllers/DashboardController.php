<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * The landing page for every authenticated user.
     */
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user->canAccessAdmin()) {
            return to_route('admin.dashboard');
        }

        return Inertia::render('Dashboard/Member/Index', [
            'account' => [
                'created_at' => $user->created_at,
                'email_verified' => $user->hasVerifiedEmail(),
                'two_factor_enabled' => $user->hasEnabledTwoFactorAuthentication(),
                'roles' => $user->getRoleNames(),
            ],
        ]);
    }
}
