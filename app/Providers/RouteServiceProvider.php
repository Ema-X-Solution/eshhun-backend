<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    // protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });

        // OTP sending is limited per phone number, with a looser per-IP ceiling.
        RateLimiter::for('otp-send', function (Request $request) {
            $phone = (string) $request->input('contact_number');

            return [
                Limit::perMinutes(10, 3)->by('otp-send:phone:' . ($phone !== '' ? $phone : $request->ip())),
                Limit::perMinutes(10, 20)->by('otp-send:ip:' . $request->ip()),
            ];
        });

        // OTP checking is limited per phone number so a code cannot be brute forced.
        RateLimiter::for('otp-verify', function (Request $request) {
            $phone = (string) $request->input('contact_number');

            return Limit::perMinutes(10, 5)->by('otp-verify:phone:' . ($phone !== '' ? $phone : $request->ip()));
        });
    }
}
