<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PasswordResetLinkController extends Controller
{
    /**
     * Mostrar la vista de solicitud de recuperacion.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/ForgotPassword', [
            'status' => session('status'),
            'resetCode' => session('reset_code'),
            'resetEmail' => session('reset_email'),
        ]);
    }

    /**
     * Generar un codigo de recuperacion y mostrarlo en pantalla.
     *
     * En vez de enviar un email con un link, se genera un codigo de 6 digitos
     * que se guarda en cache y se devuelve al frontend para que el usuario
     * lo ingrese manualmente en la siguiente pantalla.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['No encontramos un usuario con ese correo electronico.'],
            ]);
        }

        // Codigo numerico de 6 digitos, expira en 15 minutos
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put("password_reset_{$request->email}", [
            'code' => $code,
            'attempts' => 0,
        ], now()->addMinutes(15));

        return back()->with([
            'reset_code' => $code,
            'reset_email' => $request->email,
        ]);
    }
}
