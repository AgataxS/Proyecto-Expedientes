<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class NewPasswordController extends Controller
{
    /**
     * Mostrar el formulario para ingresar el codigo y la nueva contrasena.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('Auth/ResetPasswordCode', [
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Validar el codigo de recuperacion y actualizar la contrasena.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $cacheKey = "password_reset_{$request->email}";
        $cached = Cache::get($cacheKey);

        if (! $cached) {
            throw ValidationException::withMessages([
                'code' => ['El codigo ha expirado. Solicita uno nuevo.'],
            ]);
        }

        // Maximo 5 intentos para evitar fuerza bruta
        if ($cached['attempts'] >= 5) {
            Cache::forget($cacheKey);

            throw ValidationException::withMessages([
                'code' => ['Demasiados intentos fallidos. Solicita un nuevo codigo.'],
            ]);
        }

        if (! hash_equals($cached['code'], (string) $request->code)) {
            $cached['attempts']++;
            Cache::put($cacheKey, $cached, now()->addMinutes(15));

            throw ValidationException::withMessages([
                'code' => ['El codigo ingresado no es correcto.'],
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['No encontramos un usuario con ese correo electronico.'],
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));
        Cache::forget($cacheKey);

        return redirect()->route('login')->with('status', 'Tu contrasena ha sido restablecida exitosamente.');
    }
}
