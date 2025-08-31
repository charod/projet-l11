<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserRegisteredEvent;
use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'username' => 'required|string|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'profile_type' => 'required|in:particulier,professionnel,admin', // Validation pour le type de profil
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'username' => $request->username,
            'phone' => $request->phone,
            'profile_type' => $request->profile_type, // Enregistrement du type de profil
        ]);
        UserRegisteredEvent::dispatch($user);
         Auth::login($user); // Optionnel : Connecter l'utilisateur après l'inscription



        return redirect()->route('users.index');
    }
public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        if (Auth::attempt($credentials)) {
           $request->session()->regenerate();

            return redirect()->intended('/')->with('success', 'Vous êtes connecté avec succès.');
        }
        return back()->withErrors([
            'email' => 'Les informations d\'identification fournies ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');

    }
    public function logout(Request $request)    
    {
       Auth::logout();
       $request->session()->invalidate();
       $request->session()->regenerateToken();
         return redirect('/login')->with('success', 'Vous êtes déconnecté avec succès.');
    }
}