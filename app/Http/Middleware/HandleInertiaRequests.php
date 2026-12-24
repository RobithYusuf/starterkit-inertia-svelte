<?php

namespace App\Http\Middleware;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;
use Laravel\Fortify\Features;

class HandleInertiaRequests extends Middleware
{
    /**
     * Session keys that are shown as toast notifications.
     */
    private const array TOASTS = ['success', 'error', 'warning', 'info'];

    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $this->forwardToasts($request);

        return [
            ...parent::share($request),
            'app' => [
                'name' => config('app.name'),
                'tagline' => config('starterkit.tagline'),
                'links' => array_filter(config('starterkit.links')),
                'features' => [
                    'registration' => Features::enabled(Features::registration()),
                    'twoFactor' => Features::enabled(Features::twoFactorAuthentication()),
                ],
            ],
            'auth' => [
                'user' => fn (): ?array => $this->user($request->user()),
            ],
        ];
    }

    /**
     * Turn "redirect()->with('success', ...)" into Inertia flash data. Flash data
     * is not kept in the browser history, so a toast is never shown twice.
     */
    private function forwardToasts(Request $request): void
    {
        if (! $request->hasSession()) {
            return;
        }

        $toasts = array_filter($request->session()->only(self::TOASTS));

        if ($toasts !== []) {
            Inertia::flash($toasts);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function user(?User $user): ?array
    {
        if (! $user) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
            'is_super_admin' => $user->isSuperAdmin(),
        ];
    }
}
