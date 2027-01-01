<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;
use Symfony\Component\HttpFoundation\Response;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Respuesta inline para no complicar la estructura por ahora; puede extraerse a App\Http\Responses\LoginResponse.
        $this->app->singleton(LoginResponseContract::class, function (): LoginResponseContract {
            return new class implements LoginResponseContract
            {
                /**
                 * Create an HTTP response that represents the object.
                 *
                 * @param  Request  $request
                 */
                public function toResponse($request): Response
                {
                    if ($request->wantsJson()) {
                        return response()->json(['two_factor' => false]);
                    }

                    if ($request->user()?->rol === 'admin') {
                        return redirect()->intended('/admin');
                    }

                    return redirect()->to(route('home'));
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::loginView(fn () => view('auth.login'));

        Fortify::authenticateUsing(function (Request $request): ?User {
            $usernameField = Fortify::username();
            $email = trim($request->string($usernameField)->toString());

            if (config('fortify.lowercase_usernames')) {
                $email = Str::lower($email);
            }

            if ($email === '') {
                return null;
            }

            // SoftDeletes excluye automáticamente los usuarios con deleted_at IS NOT NULL.
            $user = User::query()
                ->where($usernameField, $email)
                ->first();

            if (! $user) {
                return null;
            }

            // TODO: implementar activación de cuenta y reenvío de correo (POST /activacion/reenviar).
            if ($user->estado === 'pendiente_activacion') {
                throw ValidationException::withMessages([
                    $usernameField => __('messages.auth.pending_activation'),
                ]);
            }

            if ($user->estado !== 'activo' || $user->password === null) {
                return null;
            }

            return Hash::check($request->string('password')->toString(), $user->password)
                ? $user
                : null;
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(app(LoginRateLimiter::class)->throttleKeyFor($request));
        });
    }
}
