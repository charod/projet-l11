<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // Pour générer un mot de passe aléatoire
use App\Events\UserRegisteredEvent; // Si vous avez cet événement

class SocialiteController extends Controller
{
    /**
     * Redirige l'utilisateur vers le fournisseur d'authentification.
     *
     * @param string $provider
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    protected function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Gère la réponse du fournisseur d'authentification.
     *
     * @param string $provider
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function handleProviderCallback($provider)
    {
        try {
            // Socialite peut parfois échouer à récupérer l'utilisateur, d'où le try-catch
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            // Gérer les erreurs de Socialite (ex: l'utilisateur annule la connexion)
            return redirect('/login')->withErrors(['socialite' => 'Impossible de se connecter via ' . ucfirst($provider) . '. Veuillez réessayer.']);
        }

        // 1. Chercher si l'utilisateur existe déjà avec cet ID de fournisseur
        $user = User::where('provider', $provider)
                      ->where('provider_id', $socialUser->id)
                      ->first();

        if ($user) {
            // L'utilisateur existe, connectez-le
            Auth::login($user);
            return redirect()->intended('/')->with('success', 'Connecté avec ' . ucfirst($provider) . '!');
        } else {
            // 2. L'utilisateur n'existe pas avec cet ID de fournisseur.
            //    Vérifier si un compte existe déjà avec cet email.
            $existingUser = null;
            if ($socialUser->getEmail()) { // Certains fournisseurs (comme Twitter, ou Apple si l'utilisateur cache son email) peuvent ne pas fournir d'email
                $existingUser = User::where('email', $socialUser->getEmail())->first();
            }


            if ($existingUser) {
                // Un utilisateur avec cet email existe déjà.
                // Ici, vous pouvez choisir de :
                //   a) Lier le compte social à l'utilisateur existant (recommandé si vous êtes sûr que c'est le même utilisateur)
                //   b) Refuser et demander à l'utilisateur de se connecter avec son email/mdp puis de lier son compte.
                //   c) Créer un nouveau compte (déconseillé, peut créer des doublons)

                // Option a) Lier le compte existant au Socialite ID
                $existingUser->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->id,
                ]);
                Auth::login($existingUser);
                return redirect()->intended('/')->with('success', 'Votre compte a été lié à ' . ucfirst($provider) . ' et vous êtes connecté!');

            } else {
                // 3. Aucun compte existant trouvé, créer un nouvel utilisateur.
                //    Certains champs peuvent manquer (phone, address, profile_type, etc.)
                //    Vous pouvez soit les rendre facultatifs, soit rediriger l'utilisateur vers un formulaire
                //    de "complétion de profil" après l'inscription sociale.

                // Génération d'un nom d'utilisateur unique si non fourni
                $username = $socialUser->getNickname() ?? $socialUser->getName() ?? Str::slug($socialUser->getEmail() ?? 'user-' . Str::random(8), '-');
                $originalUsername = $username;
                $i = 1;
                while (User::where('username', $username)->exists()) {
                    $username = $originalUsername . $i++;
                }

                // Générer un mot de passe aléatoire si nécessaire (puisque le champ est `nullable` dans la migration)
                $randomPassword = Hash::make(Str::random(24));

                $newUser = User::create([
                    'name' => $socialUser->getName() ?? $username,
                    'email' => $socialUser->getEmail(), // Si email est null, Laravel peut lever une erreur si la colonne n'est pas nullable
                    'username' => $username,
                    'password' => $randomPassword, // Pas de mot de passe à l'inscription Socialite
                    'provider' => $provider,
                    'provider_id' => $socialUser->id,
                    'profile_type' => 'particulier', // Valeur par défaut, l'utilisateur pourrait la changer
                    // Rendre les champs suivants nullable ou les demander après l'inscription
                    'phone' => null,
                    'address_line1' => null,
                    'city_name' => null,
                    'postal_code' => null,
                    'country_code' => null,
                ]);

                // Dispatch l'événement si vous l'utilisez pour l'email de bienvenue ou autre
                if (class_exists(UserRegisteredEvent::class)) {
                     UserRegisteredEvent::dispatch($newUser);
                }

                Auth::login($newUser);
                return redirect()->intended('/')->with('success', 'Bienvenue ! Vous êtes inscrit et connecté avec ' . ucfirst($provider) . '!');
            }
        }
    }

    // Méthodes spécifiques pour chaque fournisseur
    public function redirectToGoogle() { return $this->redirectToProvider('google'); }
    public function handleGoogleCallback() { return $this->handleProviderCallback('google'); }

    public function redirectToFacebook() { return $this->redirectToProvider('facebook'); }
    public function handleFacebookCallback() { return $this->handleProviderCallback('facebook'); }

    public function redirectToApple() { return $this->redirectToProvider('apple'); }
    public function handleAppleCallback() { return $this->handleProviderCallback('apple'); }
}