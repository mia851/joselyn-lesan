<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Cupon;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'dni' => 'required|digits:8|unique:'.User::class.',dni',
            'telefono' => 'required|digits:9',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // RNF-05: consentimiento explícito de la política de privacidad
            'acepta_privacidad' => 'accepted',
        ], [
            'acepta_privacidad.accepted' => 'Debes aceptar la política de privacidad para registrarte.',
            'telefono.digits' => 'El teléfono debe tener exactamente 9 dígitos.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'dni' => $request->dni,
            'telefono' => $request->telefono,
            'password' => Hash::make($request->password),
        ]);

        // Cupón de bienvenida del 10% para el nuevo cliente
        Cupon::crearBienvenida($user);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false))->with('message', '¡Bienvenido! Te regalamos un cupón del 10% para tu primera compra. Míralo en tu perfil.');
    }
}
