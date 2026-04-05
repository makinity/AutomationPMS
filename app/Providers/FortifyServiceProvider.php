<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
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
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView(fn () => view('welcome', ['activeAuthModal' => 'login']));
        Fortify::registerView(fn () => view('welcome', ['activeAuthModal' => 'activation']));
        Fortify::requestPasswordResetLinkView(fn () => view('welcome', ['activeAuthModal' => 'forgot']));
        Fortify::resetPasswordView(fn (Request $request) => view('auth.reset-password', ['request' => $request]));

        Fortify::authenticateUsing(function (Request $request): ?User {
            $login = Str::lower(trim((string) $request->input('login')));

            $user = User::query()
                ->with('employee')
                ->whereRaw('lower(email) = ?', [$login])
                ->orWhereHas('employee', fn ($query) => $query->whereRaw('lower(employee_number) = ?', [$login]))
                ->first();

            if ($user && ! $user->is_active) {
                return null;
            }

            if ($user && Hash::check((string) $request->input('password'), $user->password)) {
                $user->forceFill([
                    'last_login_at' => now(),
                ])->save();

                return $user;
            }

            return null;
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

    }
}
