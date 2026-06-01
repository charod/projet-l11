<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserRegisteredEvent;
use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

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
        'email' => 'required|string|email|max:255|unique:users,email',

        'password' => [
            'required',
            'string',
            'confirmed',
            Password::min(10)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised(),
        ],

        'username' => 'nullable|string|max:255|unique:users,username',
        'phone' => 'nullable|string|max:20',
        'profile_type' => 'required|in:particulier,professionnel,association',

        'address_line1' => 'nullable|string|max:255',
        'address_line2' => 'nullable|string|max:255',
        'city_name' => 'nullable|string|max:255',
        'country_code' => 'nullable|string|max:2|in:FR,BE,LU,ES',

        'postal_code' => [
            'nullable',
            'string',
            function ($attribute, $value, $fail) use ($request) {
                if (!$value || !$request->country_code) {
                    return;
                }

                $formats = [
                    'FR' => '/^[0-9]{5}$/',
                    'BE' => '/^[0-9]{4}$/',
                    'LU' => '/^[0-9]{4}$/',
                    'ES' => '/^(?:0[1-9]|[1-4]\d|5[0-2])\d{3}$/',
                ];

                $country = $request->country_code;

                if (isset($formats[$country]) && !preg_match($formats[$country], $value)) {
                    $fail("Le code postal ne correspond pas au format du pays sélectionné ($country).");
                }
            },
        ],
    ], [
    'password.required' => 'Créez un mot de passe pour sécuriser votre compte.',

    'password.confirmed' => 'La confirmation du mot de passe est incorrecte.',

    'password.min' => 'Utilisez au moins 10 caractères pour un mot de passe plus sécurisé.',

    'password.mixed' => 'Ajoutez une lettre majuscule et une lettre minuscule.',

    'password.letters' => 'Ajoutez au moins une lettre.',

    'password.numbers' => 'Ajoutez au moins un chiffre.',

    'password.symbols' => 'Ajoutez au moins un caractère spécial (! @ # $ % & * ...).',

    'password.uncompromised' => 'Ce mot de passe apparaît dans des bases de données compromises. Choisissez-en un autre.',
]);
    if ($request->filled('username')) {
        $baseUsername = Str::slug($request->username, '');
    } else {
        $baseUsername = Str::slug($request->name, '');
    }

    if (empty($baseUsername)) {
        $baseUsername = 'user';
    }

    $username = $baseUsername;
    $counter = 1;

    while (User::where('username', $username)->exists()) {
        $username = $baseUsername . $counter;
        $counter++;
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'username' => $username,
        'phone' => $request->phone,
        'profile_type' => $request->profile_type,

        'address_line1' => $request->address_line1,
        'address_line2' => $request->address_line2,
        'city_name' => $request->city_name,
        'postal_code' => $request->postal_code,
        'country_code' => $request->country_code,
    ]);

    $user->sendEmailVerificationNotification();

    UserRegisteredEvent::dispatch($user);

    Auth::login($user);

    return redirect()
        ->route('verification.notice')
        ->with('success', 'Inscription réussie ! Un email de confirmation vous a été envoyé.');
}
public function showLoginForm()
    {
        return view('auth.login');
    }

 public function login(Request $request)
{
    if (RateLimiter::tooManyAttempts($request->ip(), 5)) {
        $seconds = RateLimiter::availableIn($request->ip());
        return back()->withErrors([
            'email' => "Trop de tentatives de connexion. Veuillez réessayer dans $seconds secondes.",
        ])->onlyInput('email');
    }
    $credentials = $request->validate([
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);
$remember = $request->has('remember');
    if (Auth::attempt($credentials, $remember)) {
        $user = Auth::user();

        if ($user->is_banned) {
            $reason = $user->banned_reason;
            Auth::logout();
            $request->session()->invalidate();
            
            return back()->withErrors([
                'email' => $reason 
                    ? "Compte banni. Motif : $reason" 
                    : "Ce compte a été banni définitivement.",
            ])->onlyInput('email');
        }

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