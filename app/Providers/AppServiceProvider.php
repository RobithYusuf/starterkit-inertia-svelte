<?php

namespace App\Providers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Inertia\ExceptionResponse;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureAuthorization();
        $this->configureErrorPages();
    }

    /**
     * Safer framework defaults.
     */
    private function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);
        Model::shouldBeStrict(! $this->app->isProduction());
        DB::prohibitDestructiveCommands($this->app->isProduction());

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceHttps();
        }

        Password::defaults(fn (): Password => $this->app->isProduction()
            ? Password::min(8)->letters()->mixedCase()->numbers()
            : Password::min(8));
    }

    /**
     * Super admins pass every permission check. Checks about a specific model
     * still go through its policy, which may contain rules that apply to
     * everyone (for example: nobody can delete their own account).
     */
    private function configureAuthorization(): void
    {
        Gate::before(fn (User $user, string $ability, array $arguments = []): ?bool => $arguments === [] && $user->isSuperAdmin()
            ? true
            : null);
    }

    /**
     * Render HTTP errors with the Inertia error page. Server errors keep the
     * detailed debug page while APP_DEBUG is on.
     */
    private function configureErrorPages(): void
    {
        Inertia::handleExceptionsUsing(function (ExceptionResponse $response): mixed {
            $status = $response->statusCode();

            if ($response->request->expectsJson() && ! $response->request->inertia()) {
                return null;
            }

            if ($status === 419) {
                return back()->with('warning', __('The page expired, please try again.'));
            }

            if (! in_array($status, [403, 404, 429, 500, 503], true) || ($status >= 500 && config('app.debug'))) {
                return null;
            }

            return $response->render('Error', ['status' => $status])->withSharedData();
        });
    }
}
