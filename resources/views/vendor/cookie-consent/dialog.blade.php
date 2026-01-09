{{-- Assurez-vous d'inclure le CSS de Bootstrap 5 dans votre layout principal (app2.blade.php) --}}

<div x-data="cookieConsent" x-show="! hasConsent()" x-cloak
    class="cookie-consent-dialog fixed inset-0 z-[9999] overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
    <div class="cookie-consent-card bg-white rounded-lg shadow-xl max-w-lg w-full p-6 sm:p-8 relative">
        <button type="button" @click="rejectAll()" title="{{ __('Refuser tout') }}" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full w-8 h-8 flex items-center justify-center">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ __('Gestion des cookies') }}</h2>
        <p class="text-gray-700 mb-6">{{ __('Nous utilisons des cookies pour optimiser votre expérience utilisateur, analyser le trafic du site et diffuser des publicités personnalisées. Vous pouvez choisir d\'accepter tous les cookies ou de gérer vos préférences ci-dessous.') }}</p>

        <div class="space-y-4 mb-6">
            @foreach(config('cookie-consent.groups') as $groupName => $group)
                <div class="cookie-group-item p-4 border border-gray-200 rounded-md">
                    <div class="flex items-center justify-between cursor-pointer"
                        @click="toggleGroup('{{ $groupName }}')">
                        <div class="flex items-center">
                            @if ($groupName === 'required')
                                <input type="checkbox" checked disabled
                                    class="form-checkbox h-5 w-5 text-blue-600 rounded mr-3 cursor-not-allowed">
                            @else
                                <input type="checkbox" x-model="preferences.{{ $groupName }}"
                                    class="form-checkbox h-5 w-5 text-blue-600 rounded mr-3">
                            @endif
                            <span class="text-lg font-semibold text-gray-800">{{ __($group['label']) }}</span>
                        </div>
                        <button type="button" class="text-gray-500 hover:text-gray-700">
                            <svg class="h-5 w-5 transform" :class="{ 'rotate-180': isGroupExpanded('{{ $groupName }}') }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>
                    <div x-show="isGroupExpanded('{{ $groupName }}')" x-collapse.duration.300ms class="mt-3 text-sm text-gray-600">
                        <p class="mb-2">{{ __($group['description']) }}</p>
                        @if (!empty($group['cookies']))
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($group['cookies'] as $cookieName => $cookieDescription)
                                    <li><strong>{{ $cookieName }}:</strong> {{ __($cookieDescription) }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-3 mt-6">
            @if(config('cookie-consent.declinable'))
                <button type="button" @click="rejectAll()"
                    class="btn btn-outline-secondary w-full sm:w-auto px-5 py-2.5 rounded-md text-base font-medium transition duration-150 ease-in-out">
                    {{ __('Refuser tout') }}
                </button>
            @endif
            @if(config('cookie-consent.accept_all_button'))
                <button type="button" @click="acceptAll()"
                    class="btn btn-primary w-full sm:w-auto px-5 py-2.5 rounded-md text-base font-medium transition duration-150 ease-in-out">
                    {{ __('Accepter tout') }}
                </button>
            @endif
            <button type="button" @click="savePreferences()"
                class="btn btn-success w-full sm:w-auto px-5 py-2.5 rounded-md text-base font-medium transition duration-150 ease-in-out">
                {{ __('Enregistrer les préférences') }}
            </button>
        </div>

        @if(config('cookie-consent.cookie_policy_url'))
            <p class="text-sm text-center text-gray-500 mt-6">
                {{ __('En savoir plus sur notre') }} <a href="{{ config('cookie-consent.cookie_policy_url') }}" class="text-blue-600 hover:text-blue-800 font-medium underline">{{ __('politique de cookies') }}</a>.
            </p>
        @endif
    </div>
</div>

{{-- Le script Alpine.js est nécessaire pour les fonctionnalités interactives du dialogue. --}}
{{-- Si vous n'utilisez pas déjà Alpine.js, vous devrez l'ajouter à votre layout principal : --}}
{{-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}

<style>
    /* Masquer le dialogue tant qu'Alpine.js n'a pas traité x-show */
    [x-cloak] { display: none !important; }

    /* Styles personnalisés pour le dialogue de consentement */
    .cookie-consent-dialog {
        display: flex; /* Utiliser flex pour le centrage */
        align-items: center; /* Centrer verticalement */
        justify-content: center; /* Centrer horizontalement */
        position: fixed;
        inset: 0;
        z-index: 9999;
        background-color: rgba(0, 0, 0, 0.5); /* Arrière-plan semi-transparent */
    }

    .cookie-consent-card {
        background-color: #fff;
        border-radius: 0.75rem; /* Coins arrondis */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* Ombre douce */
        max-width: 32rem; /* Largeur maximale */
        width: 100%;
        padding: 2rem; /* Padding interne */
        position: relative;
    }

    .cookie-consent-card h2 {
        font-size: 1.875rem; /* Taille du titre */
        font-weight: 700;
        color: #1a202c; /* Couleur du texte sombre */
        margin-bottom: 1rem;
    }

    .cookie-consent-card p {
        font-size: 1rem;
        color: #4a5568;
        margin-bottom: 1.5rem;
    }

    .cookie-group-item {
        border: 1px solid #e2e8f0;
        border-radius: 0.375rem;
        padding: 1rem;
        transition: all 0.2s ease-in-out;
    }
    .cookie-group-item:hover {
        border-color: #a0aec0;
    }

    .cookie-group-item .form-checkbox {
        /* Personnaliser l'apparence de la checkbox si nécessaire, Bootstrap le fait déjà bien */
        border-radius: 0.25rem;
        height: 1.25rem;
        width: 1.25rem;
        color: #2563eb; /* Un bleu plus profond pour la checkbox */
    }

    .cookie-group-item .cursor-not-allowed {
        opacity: 0.6; /* Rendre l'input "disabled" un peu grisé */
    }

    .cookie-group-item span {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2d3748;
    }

    .cookie-group-item button svg {
        transition: transform 0.2s ease-in-out;
    }
    .cookie-group-item button svg.rotate-180 {
        transform: rotate(180deg);
    }

    .cookie-group-item .text-sm {
        font-size: 0.875rem;
        color: #4a5568;
    }

    .cookie-consent-card .btn {
        padding: 0.625rem 1.25rem;
        font-size: 1rem;
        font-weight: 500;
        border-radius: 0.375rem;
        transition: all 0.15s ease-in-out;
    }

    .cookie-consent-card .btn-primary {
        background-color: #2563eb; /* Un bleu plus profond */
        border-color: #2563eb;
        color: #fff;
    }
    .cookie-consent-card .btn-primary:hover {
        background-color: #1e40af;
        border-color: #1e40af;
    }

    .cookie-consent-card .btn-outline-secondary {
        border: 1px solid #e2e8f0;
        color: #4a5568;
    }
    .cookie-consent-card .btn-outline-secondary:hover {
        background-color: #f7fafc;
        border-color: #a0aec0;
        color: #2d3748;
    }
    
    .cookie-consent-card .btn-success { /* Style pour le bouton "Enregistrer les préférences" */
        background-color: #10b981; /* Un vert apaisant */
        border-color: #10b981;
        color: #fff;
    }
    .cookie-consent-card .btn-success:hover {
        background-color: #059669;
        border-color: #059669;
    }

    .cookie-consent-card a {
        color: #2563eb;
        text-decoration: underline;
    }
    .cookie-consent-card a:hover {
        color: #1e40af;
    }
</style>