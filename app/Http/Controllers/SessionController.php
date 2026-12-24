<?php

namespace App\Http\Controllers;

use App\Support\UserAgent;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Lists and revokes browser sessions. Requires SESSION_DRIVER=database.
 */
class SessionController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Dashboard/Sessions', [
            'supported' => $this->isSupported(),
            'sessions' => $this->sessions($request),
        ]);
    }

    /**
     * Log out a single session.
     */
    public function destroy(Request $request, string $session): RedirectResponse
    {
        $request->validate(['password' => ['required', 'current_password']]);

        abort_unless($this->isSupported(), 404);

        $sessionId = $this->query($request)
            ->pluck('id')
            ->first(fn (string $id): bool => hash_equals($this->publicId($id), $session));

        abort_if($sessionId === null || $sessionId === $request->session()->getId(), 404);

        $this->query($request)->where('id', $sessionId)->delete();
        $this->revokeRememberCookies($request);

        return back()->with('success', __('The session has been logged out.'));
    }

    /**
     * Log out every session except the current one.
     */
    public function destroyOthers(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'current_password']]);

        abort_unless($this->isSupported(), 404);

        $this->query($request)->where('id', '!=', $request->session()->getId())->delete();
        $this->revokeRememberCookies($request);

        return back()->with('success', __('All other sessions have been logged out.'));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function sessions(Request $request): array
    {
        if (! $this->isSupported()) {
            return [];
        }

        return $this->query($request)
            ->orderByDesc('last_activity')
            ->get()
            ->map(fn (object $session): array => [
                'id' => $this->publicId($session->id),
                'ip_address' => $session->ip_address,
                'is_current_device' => $session->id === $request->session()->getId(),
                'last_active' => Carbon::createFromTimestamp($session->last_activity)->diffForHumans(),
                'device' => (new UserAgent((string) $session->user_agent))->toArray(),
            ])
            ->values()
            ->all();
    }

    private function isSupported(): bool
    {
        return config('session.driver') === 'database';
    }

    private function query(Request $request): Builder
    {
        return DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', $request->user()->getAuthIdentifier());
    }

    /**
     * The real session id is a credential and must never reach the browser.
     */
    private function publicId(string $sessionId): string
    {
        return hash_hmac('sha256', $sessionId, (string) config('app.key'));
    }

    /**
     * A revoked device could sign itself back in with its "remember me" cookie,
     * so all cookies are invalidated and only the current one is renewed.
     */
    private function revokeRememberCookies(Request $request): void
    {
        $user = $request->user();

        $user->setRememberToken(Str::random(60));
        $user->save();

        if ($request->hasCookie(Auth::guard('web')->getRecallerName())) {
            Auth::guard('web')->login($user, remember: true);
        }
    }
}
