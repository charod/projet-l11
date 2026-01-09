@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-8 col-md-10"> {{-- Ajustement des colonnes pour une meilleure responsivité --}}
            <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeInUp"> {{-- Animation d'entrée --}}
                <div class="card-header bg-gradient-primary text-white text-center py-4 rounded-top-4"> {{-- En-tête avec dégradé --}}
                    <h2 class="mb-0 fw-bold display-5">{{ __('Créer votre compte') }}</h2> {{-- Titre plus grand et impactant --}}
                    <p class="lead mt-2 mb-0">{{ __("Rejoignez notre communauté en quelques étapes.") }}</p> {{-- Sous-titre --}}
                </div>
                <div class="card-body p-md-5 p-4"> {{-- Padding adaptatif --}}

                    {{-- Section d'authentification sociale --}}
                    <div class="text-center mb-5">
                        <p class="text-muted mb-4 fs-6">{{ __("Connectez-vous ou inscrivez-vous avec :") }}</p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap"> {{-- Espacement réduit entre les boutons --}}
                            <a href="{{ route('auth.google') }}" class="btn btn-social btn-google">
                                <i class="fab fa-google me-2"></i> {{-- Icône Font Awesome --}}
                                Google
                            </a>
                            <a href="{{ route('auth.facebook') }}" class="btn btn-social btn-facebook">
                                <i class="fab fa-facebook-f me-2"></i> {{-- Icône Font Awesome --}}
                                Facebook
                            </a>
                            @if(preg_match('/(Mac|iPhone|iPad)/i', $_SERVER['HTTP_USER_AGENT']) || (isset($_SERVER['HTTP_SEC_FETCH_DEST']) && $_SERVER['HTTP_SEC_FETCH_DEST'] === 'document'))
                            <a href="{{ route('auth.apple') }}" class="btn btn-social btn-apple">
                                <i class="fab fa-apple me-2"></i> {{-- Icône Font Awesome --}}
                                Apple
                            </a>
                            @endif
                        </div>
                    </div>

                    <div class="divider text-center my-5">
                        <span class="bg-white px-3 text-muted fw-bold">{{ __("Ou utilisez votre adresse e-mail") }}</span>
                    </div>

                    <form method="POST" action="{{ route('register') }}" id="register-form">
                        @csrf

                        {{-- --- DÉBUT DES INFORMATIONS PERSONNELLES --- --}}
                        <h5 class="text-center mb-4 text-secondary"><i class="fas fa-user-circle me-2"></i> {{ __('Vos informations personnelles') }}</h5>

                        <div class="row g-3 mb-4"> {{-- Utilisation de g-3 pour l'espacement des colonnes et lignes --}}
                            <div class="col-md-6">
                                <label for="name" class="form-label mb-1">{{ __('Nom complet') }}</label>
                                <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="{{ __('Ex: Jean Dupont') }}">
                                @error('name') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label mb-1">{{ __('Adresse E-Mail') }}</label>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="{{ __('Ex: votre.email@exemple.com') }}">
                                @error('email') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="username" class="form-label mb-1">{{ __('Nom d\'utilisateur') }}</label>
                                <input id="username" type="text" class="form-control form-control-lg @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" placeholder="{{ __('Ex: jeandupont88') }}">
                                @error('username') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label mb-1">{{ __('Téléphone (Facultatif)') }}</label>
                                <input id="phone" type="tel" class="form-control form-control-lg @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="{{ __('Ex: 06 12 34 56 78') }}">
                                @error('phone') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                        </div>
                        {{-- --- FIN DES INFORMATIONS PERSONNELLES --- --}}


                        {{-- --- DÉBUT DES CHAMPS D'ADRESSE --- --}}
                        <hr class="my-5">
                        <h5 class="text-center mb-4 text-secondary"><i class="fas fa-map-marker-alt me-2"></i> {{ __('Votre adresse de livraison') }}</h5>

                        <div class="row g-3 mb-4">
                            <div class="col-md-12">
                                <label for="address_line1" class="form-label mb-1">{{ __('Adresse Ligne 1') }}</label>
                                <input id="address_line1" type="text" class="form-control form-control-lg @error('address_line1') is-invalid @enderror" name="address_line1" value="{{ old('address_line1') }}" required autocomplete="address-line1" placeholder="{{ __('Ex: 12 Rue de la Paix') }}">
                                @error('address_line1') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="address_line2" class="form-label mb-1">{{ __('Adresse Ligne 2 (Facultatif)') }}</label>
                                <input id="address_line2" type="text" class="form-control form-control-lg @error('address_line2') is-invalid @enderror" name="address_line2" value="{{ old('address_line2') }}" autocomplete="address-line2" placeholder="{{ __('Ex: Appartement 3B, Bât. C') }}">
                                @error('address_line2') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="postal_code" class="form-label mb-1">{{ __('Code Postal') }}</label>
                                <input id="postal_code" type="text" class="form-control form-control-lg @error('postal_code') is-invalid @enderror" name="postal_code" value="{{ old('postal_code') }}" required autocomplete="postal-code" placeholder="{{ __('Ex: 75001') }}">
                                @error('postal_code') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="city_name" class="form-label mb-1">{{ __('Ville') }}</label>
                                <input id="city_name" type="text" class="form-control form-control-lg @error('city_name') is-invalid @enderror" name="city_name" value="{{ old('city_name') }}" required autocomplete="address-level2" placeholder="{{ __('Ex: Paris') }}">
                                @error('city_name') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="country_code" class="form-label mb-1">{{ __('Pays') }}</label>
                                <select id="country_code" class="form-select form-select-lg @error('country_code') is-invalid @enderror" name="country_code" required autocomplete="country-name">
                                    <option value="">{{ __('Sélectionnez un pays') }}</option>
                                    <option value="FR" {{ old('country_code') == 'FR' ? 'selected' : '' }}>France</option>
                                    <option value="BE" {{ old('country_code') == 'BE' ? 'selected' : '' }}>Belgique</option>
                                    <option value="LU" {{ old('country_code') == 'LU' ? 'selected' : '' }}>Luxembourg</option>
                                    <option value="ES" {{ old('country_code') == 'ES' ? 'selected' : '' }}>Espagne</option>
                                    {{-- Ajoutez d'autres pays au besoin --}}
                                </select>
                                @error('country_code') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                        </div>
                        {{-- --- FIN DES CHAMPS D'ADRESSE --- --}}

                        {{-- --- DÉBUT DES INFORMATIONS DE COMPTE ET SÉCURITÉ --- --}}
                        <hr class="my-5">
                        <h5 class="text-center mb-4 text-secondary"><i class="fas fa-lock me-2"></i> {{ __('Paramètres de sécurité') }}</h5>

                        <div class="row g-3 mb-4">
                            <div class="col-md-12">
                                <label for="profile_type" class="form-label mb-1">{{ __('Type de profil') }}</label>
                                <select id="profile_type" name="profile_type" class="form-select form-select-lg @error('profile_type') is-invalid @enderror" required>
                                    <option value="particulier" {{ old('profile_type') == 'particulier' ? 'selected' : '' }}>{{ __('Particulier') }}</option>
                                    <option value="professionnel" {{ old('profile_type') == 'professionnel' ? 'selected' : '' }}>{{ __('Professionnel') }}</option>
                                    <option value="association" {{ old('profile_type') == 'association' ? 'selected' : '' }}>{{ __('Association') }}</option>
                                </select>
                                @error('profile_type') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label mb-1">{{ __('Mot de passe') }}</label>
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="{{ __('Minimum 8 caractères') }}">
                                @error('password') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password-confirm" class="form-label mb-1">{{ __('Confirmer le mot de passe') }}</label>
                                <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('Confirmez votre mot de passe') }}">
                            </div>
                        </div>

                        <div class="form-check mb-5 d-flex align-items-start">
                            <input class="form-check-input me-3 custom-checkbox" type="checkbox" id="accept-terms" name="accept_terms" required>
                            <label class="form-check-label text-muted small" for="accept-terms">
                                J'ai lu et j'accepte les <a href="{{ route('cgv') }}" target="_blank" class="fw-bold text-decoration-none text-primary hover-underline">Conditions Générales de Vente</a> *
                            </label>
                            @error('accept_terms')
                                <div class="invalid-feedback" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-8 offset-md-2"> {{-- Centrer le bouton sur des écrans plus grands --}}
                                <button type="submit" class="btn btn-primary custom-btn-primary w-100 py-3 mt-3 animate__animated animate__pulse animate__infinite" style="animation-duration: 2s;">{{ __('Créer mon compte') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Assurez-vous d'avoir jQuery avant jQuery UI --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('register-form');
        const termsCheckbox = document.getElementById('accept-terms');
        const cityNameInput = $('#city_name');
        const postalCodeInput = $('#postal_code');

        // Fonction pour initialiser l'autocomplétion
        function initAutocomplete(inputElement, urlRoute, requestParam, resultMapper) {
            inputElement.autocomplete({
                source: function(request, response) {
                    if (!request.term.trim()) {
                        response([]);
                        return;
                    }
                    $.ajax({
                        url: urlRoute,
                        dataType: "json",
                        data: { [requestParam]: request.term },
                        success: function(data) {
                            response(data.map(resultMapper));
                        },
                        error: function() {
                            response([]);
                        }
                    });
                },
                minLength: 2,
                select: function(event, ui) {
                    // Si l'utilisateur a choisi une ville par CP ou l'inverse
                    if (ui.item.city_name) {
                        cityNameInput.val(ui.item.city_name);
                    }
                    if (ui.item.postal_code) {
                        postalCodeInput.val(ui.item.postal_code);
                    }
                    // Mettre à jour l'input courant avec la valeur appropriée (le nom de la ville ou le CP)
                    $(this).val(ui.item.value || ui.item.label);
                    return false;
                },
                focus: function() {
                    return false; // Empêche la mise à jour de l'input lors du survol
                }
            }).autocomplete("instance")._renderItem = function(ul, item) {
                // Rendre les éléments de la liste plus stylisés
                return $("<li>")
                    .append("<div>" + item.label + "</div>")
                    .appendTo(ul);
            };
        }

        // Mappers pour formater les résultats d'API
        const cityMapper = item => ({
            label: item.city_name + ' (' + item.postal_code + ')',
            value: item.city_name,
            city_name: item.city_name,
            postal_code: item.postal_code
        });

        const postalCodeMapper = item => ({
            label: item.postal_code + ' - ' + item.city_name,
            value: item.postal_code, // La valeur affichée dans le champ si sélectionné
            city_name: item.city_name,
            postal_code: item.postal_code
        });

        // Initialiser l'autocomplétion pour le code postal
        initAutocomplete(postalCodeInput, "{{ route('get.cities.by.postal.code') }}", 'postal_code', postalCodeMapper);

        // Initialiser l'autocomplétion pour la ville
        initAutocomplete(cityNameInput, "{{ route('search.cities') }}", 'query', cityMapper);


        // Logique de validation du formulaire (existante)
        form.addEventListener('submit', function(e) {
            if (!termsCheckbox.checked) {
                e.preventDefault();
                termsCheckbox.classList.add('is-invalid');
                const feedbackElement = termsCheckbox.closest('.form-check').querySelector('.invalid-feedback');
                if (feedbackElement) {
                    feedbackElement.style.display = 'block';
                }
                termsCheckbox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                termsCheckbox.focus();
                let attempts = 0;
                const shakeInterval = setInterval(() => {
                    const errorElement = termsCheckbox.parentElement;
                    errorElement.style.transform = `translateX(${attempts % 2 === 0 ? '5px' : '-5px'})`;
                    attempts++;
                    if (attempts > 6) {
                        clearInterval(shakeInterval);
                        errorElement.style.transform = '';
                    }
                }, 50);
            }
        });

        termsCheckbox.addEventListener('change', function() {
            const feedbackElement = this.closest('.form-check').querySelector('.invalid-feedback');
            if (this.checked) {
                this.classList.remove('is-invalid');
                if (feedbackElement) {
                    feedbackElement.style.display = 'none';
                }
            } else {
                 this.classList.add('is-invalid');
                 if (feedbackElement) {
                    feedbackElement.style.display = 'block';
                }
            }
        });
    });
</script>
@endpush

@push('styles')
{{-- Inclure Animate.css pour de belles animations --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
{{-- Inclure le thème CSS de jQuery UI (ou votre propre thème) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css"/>
{{-- Font Awesome pour les icônes --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


<style>
    /* ------------------------------------- */
    /* GLOBAL & UTILITIES */
    /* ------------------------------------- */
    :root {
        /* ----- Couleurs Primaires (ajustez si votre template utilise d'autres couleurs) ----- */
        --primary-color: #007bff; /* Bleu vibrant de Bootstrap */
        --primary-dark: #0056b3;
        --secondary-color: #6c757d; /* Gris secondaire */
        --accent-color: #28a745; /* Vert pour les succès ou accents */
        /* ----------------------------------------------------------------------------------- */

        /* ----- Couleurs de Fond et de Texte (pour le formulaire, PAS le BODY général) ----- */
        --background-light: #f4f7f6; /* Fond très léger pour le conteneur du formulaire si nécessaire */
        --border-color-light: #e0e0e0; /* Bordure plus douce */
        --card-bg: #ffffff; /* Fond de la carte du formulaire */
        --text-dark: #343a40; /* Texte principal sombre */
        --text-light: #ffffff;
        --shadow-base: rgba(0, 0, 0, 0.08);
        --shadow-hover: rgba(0, 0, 0, 0.15);
    }

    /* NOTE IMPORTANTE: J'ai retiré le style du 'body' ici. Votre 'layouts/app2.blade.php'
       devrait gérer l'arrière-plan général de la page.
       Si vous voulez un fond légèrement différent pour la zone autour du formulaire
       mais que votre layout est très blanc, vous pouvez ajouter:
       .container.py-5 {
           background-color: var(--background-light); // Ou toute autre couleur de fond subtile
           border-radius: 1.5rem;
           // Ajoutez un léger padding ou une ombre si désiré
       }
       Cependant, par défaut, le formulaire "flottera" sur le fond de votre template.
    */

    .container.py-5 {
        padding-top: 4rem !important;
        padding-bottom: 4rem !important;
      background-color: rgba(255, 255, 255, 0.9); 
         border-radius: 1.5rem; */
        box-shadow: 0 0 20px rgba(0,0,0,0.1); 
    }

    body { /* Garde la police et la line-height, mais retire le background */
        font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-dark);
        line-height: 1.6;
    }

    /* ------------------------------------- */
    /* CARD STYLES */
    /* ------------------------------------- */
    .card {
        border-radius: 1.5rem;
        box-shadow: 0 15px 40px var(--shadow-base);
        overflow: hidden;
        background-color: var(--card-bg); /* S'assure que la carte est blanche */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px var(--shadow-hover);
    }

    .card-header {
        background: linear-gradient(45deg, var(--primary-color) 0%, #0d6efd 100%); /* Dégradé d'en-tête */
        color: var(--text-light);
        padding: 2.5rem 0;
        font-size: 1.8rem;
        font-weight: 700;
        border-bottom: none;
        border-top-left-radius: 1.5rem !important;
        border-top-right-radius: 1.5rem !important;
    }
    .card-header h2 {
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }
    .card-header .lead {
        font-size: 1.15rem;
        opacity: 0.9;
    }

    .card-body {
        padding: 3.5rem;
    }

    /* ------------------------------------- */
    /* FORM ELEMENTS */
    /* ------------------------------------- */
    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control,
    .form-select {
        border: 1px solid var(--border-color-light);
        border-radius: 0.6rem;
        padding: 0.9rem 1.2rem;
        transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        font-size: 1rem;
        color: var(--text-dark);
    }
    .form-control-lg {
        padding: 0.9rem 1.4rem;
        font-size: 1.05rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.3rem rgba(0, 123, 255, 0.28);
        outline: none;
    }

    .form-control::placeholder {
        color: #adb5bd;
        opacity: 0.7;
    }

    /* ------------------------------------- */
    /* SECTIONS & DIVIDERS */
    /* ------------------------------------- */
    .divider {
        position: relative;
        height: 1px;
        background: var(--border-color-light);
        margin: 4rem 0;
    }
    .divider span {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: var(--card-bg); /* Le fond du span est blanc pour ressortir */
        padding: 0 20px;
        color: var(--secondary-color);
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    hr {
        border-top: 1px solid var(--border-color-light);
        margin: 4rem 0;
    }
    h5.text-secondary {
        color: #495057 !important;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 2rem !important;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    h5.text-secondary i {
        color: var(--primary-color);
        margin-right: 0.75rem;
    }


    /* ------------------------------------- */
    /* SOCIAL BUTTONS */
    /* ------------------------------------- */
    .btn-social {
        padding: 0.9rem 1.8rem;
        font-size: 1.05rem;
        font-weight: 600;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease-in-out;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
        min-width: 180px;
    }
    .btn-social i {
        font-size: 1.2rem;
    }

    .btn-google {
        background-color: #ffffff;
        color: #dc3545; /* Rouge Google */
        border: 1px solid #dee2e6;
    }
    .btn-google:hover {
        background-color: #f8f9fa;
        border-color: #ced4da;
        color: #c82333;
        box-shadow: 0 6px 15px rgba(220, 53, 69, 0.2);
    }

    .btn-facebook {
        background-color: #1877f2;
        color: white;
        border: 1px solid #1877f2;
    }
    .btn-facebook:hover {
        background-color: #145cb3;
        border-color: #145cb3;
        box-shadow: 0 6px 15px rgba(24, 119, 242, 0.35);
    }

    .btn-apple {
        background-color: #000000;
        color: white;
        border: 1px solid #000000;
    }
    .btn-apple:hover {
        background-color: #333333;
        border-color: #333333;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.35);
    }

    /* ------------------------------------- */
    /* CHECKBOX & TERMS */
    /* ------------------------------------- */
    .form-check-input.custom-checkbox {
        width: 1.45em;
        height: 1.45em;
        margin-top: 0.1em;
        border-radius: 0.45em;
        border: 2px solid var(--border-color-light);
        accent-color: var(--primary-color);
        cursor: pointer;
    }
    .form-check-input.custom-checkbox:focus {
        box-shadow: 0 0 0 0.3rem rgba(0, 123, 255, 0.28);
    }
    .form-check-label {
        font-size: 0.9rem;
        color: var(--secondary-color);
        padding-left: 0.2rem;
    }
    .form-check-label a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.2s ease, text-decoration 0.2s ease;
    }
    .form-check-label a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }
    .form-check .invalid-feedback {
        margin-left: 1.75rem;
        margin-top: 0.5rem;
    }

    /* ------------------------------------- */
    /* SUBMIT BUTTON */
    /* ------------------------------------- */
    .custom-btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        padding: 1.1rem 1.8rem;
        font-size: 1.25rem;
        font-weight: 700;
        border-radius: 0.75rem;
        transition: all 0.3s ease-in-out;
        letter-spacing: 0.75px;
        text-transform: uppercase;
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.2);
    }

    .custom-btn-primary:hover {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 123, 255, 0.35);
    }

    /* ------------------------------------- */
    /* ERROR FEEDBACK */
    /* ------------------------------------- */
    .invalid-feedback {
        color: #dc3545;
        font-size: 0.85em;
        margin-top: 0.4rem;
    }
    .is-invalid {
        border-color: #dc3545 !important;
    }

    /* ------------------------------------- */
    /* JQUERY UI AUTOCOMPLETE STYLES */
    /* ------------------------------------- */
    .ui-autocomplete {
        max-height: 350px;
        overflow-y: auto;
        overflow-x: hidden;
        z-index: 1060;
        background-color: var(--card-bg);
        border: 1px solid var(--border-color-light);
        border-radius: 0.75rem;
        box-shadow: 0 10px 30px var(--shadow-medium);
        padding: 0.75rem 0;
        list-style: none;
        margin: 0;
    }
    .ui-menu-item {
        padding: 1rem 1.8rem;
        cursor: pointer;
        font-size: 1rem;
        color: var(--text-dark);
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    .ui-menu-item:hover, .ui-state-active {
        background-color: var(--primary-color) !important;
        color: var(--text-light) !important;
        border-radius: 0.6rem;
        margin: 0 0.75rem;
    }
    .ui-state-active, .ui-state-focus {
        border: none !important;
    }


    /* ------------------------------------- */
    /* RESPONSIVITY */
    /* ------------------------------------- */

    /* Extra large devices (large desktops, 1200px and up) */
    @media (min-width: 1200px) {
        .col-xl-7 {
            flex: 0 0 auto;
            width: 58.33333333%;
        }
    }

    /* Large devices (desktops, 992px and up) */
    @media (max-width: 1199.98px) {
        .card-body {
            padding: 3rem;
        }
        .card-header h2 {
            font-size: 2.2rem;
        }
    }

    /* Medium devices (tablets, 768px and up) */
    @media (max-width: 991.98px) {
        .card {
            border-radius: 1.2rem;
        }
        .card-header {
            padding: 2rem 0;
        }
        .card-header h2 {
            font-size: 2rem;
        }
        .card-body {
            padding: 2.5rem;
        }
        .divider {
            margin: 3rem 0;
        }
        hr {
            margin: 3rem 0;
        }
        .btn-social {
            width: 100%;
            margin-bottom: 0.75rem;
        }
        h5.text-secondary {
            font-size: 1.25rem;
            margin-bottom: 1.5rem !important;
        }
        .form-control-lg, .form-select-lg {
            padding: 0.8rem 1.2rem;
            font-size: 1rem;
        }
        .custom-btn-primary {
            font-size: 1.1rem;
            padding: 1rem 1.5rem;
        }
    }

    /* Small devices (landscape phones, 576px and up) */
    @media (max-width: 767.98px) {
        .container.py-5 {
            padding-top: 2.5rem !important;
            padding-bottom: 2.5rem !important;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 10px 25px var(--shadow-base);
        }
        .card-header {
            padding: 1.5rem 0;
        }
        .card-header h2 {
            font-size: 1.8rem;
        }
        .card-header .lead {
            font-size: 1rem;
        }
        .card-body {
            padding: 1.8rem;
        }
        .col-md-6 { /* Les colonnes prennent toute la largeur sur mobile */
            width: 100%;
        }
        .divider {
            margin: 2.5rem 0;
        }
        hr {
            margin: 2.5rem 0;
        }
        h5.text-secondary {
            font-size: 1.15rem;
            margin-bottom: 1.2rem !important;
            text-align: center;
        }
        .form-label {
            text-align: left !important;
        }
        .form-check {
            flex-direction: column;
            align-items: flex-start !important;
        }
        .form-check-input.custom-checkbox {
            margin-bottom: 0.5rem;
        }
        .form-check-label {
            padding-left: 0;
        }
        .form-check .invalid-feedback {
            margin-left: 0;
            margin-top: 0.25rem;
        }
        .custom-btn-primary {
            font-size: 1rem;
            padding: 0.9rem 1.2rem;
        }
        .col-md-8.offset-md-2 {
            margin-left: 0 !important;
            width: 100%;
        }
        .btn-social {
            min-width: unset;
        }
    }

    /* Extra small devices (portrait phones, less than 576px) */
    @media (max-width: 575.98px) {
        .card-body {
            padding: 1.2rem;
        }
        .card-header h2 {
            font-size: 1.6rem;
        }
        .card-header .lead {
            font-size: 0.95rem;
        }
        .divider span {
            padding: 0 10px;
            font-size: 0.85rem;
        }
        .form-check-label {
            font-size: 0.85rem;
        }
    }

</style>
@endpush