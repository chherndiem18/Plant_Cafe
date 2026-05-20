<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Enforce role matching validation parameters against database indices
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'role_id' => ['required', 'integer', 'in:1,3,4'], // Validates Admin, Cashier, Kitchen roles
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Generates an internal background fallback email address mapping pattern
        $generatedEmail = $request->username . '@plantcafe.local';

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $generatedEmail, 
            'role_id' => $request->role_id, // Assigns the role chosen by the user in the form view
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}