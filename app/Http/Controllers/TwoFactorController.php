<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Shows the two factor settings. The actions on the page (enable, confirm,
 * disable, regenerate codes) are handled by Laravel Fortify.
 */
class TwoFactorController extends Controller
{
    public function __invoke(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();

        $enabled = $user->hasEnabledTwoFactorAuthentication();
        $pending = ! $enabled && $user->two_factor_secret !== null;

        return Inertia::render('Dashboard/TwoFactor', [
            'enabled' => $enabled,
            'pending' => $pending,
            'qrCode' => $pending ? 'data:image/svg+xml;base64,'.base64_encode($user->twoFactorQrCodeSvg()) : null,
            'secretKey' => $pending ? decrypt($user->two_factor_secret) : null,
            'recoveryCodes' => $enabled ? $user->recoveryCodes() : [],
        ]);
    }
}
