@extends('layouts.app2')

@section('content')
<div class="register-page">
    <div class="register-glow register-glow-1"></div>
    <div class="register-glow register-glow-2"></div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-12 col-lg-6 col-xl-5">

                <div class="register-card">

                    <div class="register-header text-center">
                        <div class="register-icon">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>

                        <h1>Créer votre compte</h1>
           </div>

                    <div class="register-social">
                        <a href="{{ route('auth.google') }}" class="register-google-btn">
                            <span class="google-icon">
                                <i class="fab fa-google"></i>
                            </span>
                            Continuer avec Google
                        </a>
                    </div>

                    <div class="register-divider">
                        <span>ou avec votre email</span>
                    </div>

                    <form method="POST" action="{{ route('register') }}" id="register-form">
                        @csrf

                        <div class="register-section">
                            <div class="register-section-title">
                                <i class="bi bi-person-circle"></i>
                                Informations personnelles
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="register-label">Nom complet</label>
                                    <div class="register-input-wrap">
                                        <i class="bi bi-person register-input-icon"></i>
                                        <input id="name"
                                               type="text"
                                               name="name"
                                               value="{{ old('name') }}"
                                               class="register-input @error('name') is-invalid @enderror"
                                               required
                                               autofocus
                                               autocomplete="name"
                                               placeholder="Jean Dupont">
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="register-label">Adresse email</label>
                                    <div class="register-input-wrap">
                                        <i class="bi bi-envelope register-input-icon"></i>
                                        <input id="email"
                                               type="email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               class="register-input @error('email') is-invalid @enderror"
                                               required
                                               autocomplete="email"
                                               placeholder="email@exemple.com">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="phone" class="register-label">
                                        Téléphone <span>facultatif</span>
                                    </label>
                                    <div class="register-input-wrap">
                                        <i class="bi bi-phone register-input-icon"></i>
                                        <input id="phone"
                                               type="tel"
                                               name="phone"
                                               value="{{ old('phone') }}"
                                               class="register-input @error('phone') is-invalid @enderror"
                                               autocomplete="tel"
                                               placeholder="06 12 34 56 78">
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="register-section">
                            <div class="register-section-title">
                                <i class="bi bi-shield-lock"></i>
                                Sécurité du compte
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="profile_type" class="register-label">Type de profil</label>
                                    <div class="register-input-wrap">
                                        <i class="bi bi-briefcase register-input-icon"></i>
                                        <select id="profile_type"
                                                name="profile_type"
                                                class="register-input register-select @error('profile_type') is-invalid @enderror"
                                                required>
                                            <option value="particulier" {{ old('profile_type') == 'particulier' ? 'selected' : '' }}>Particulier</option>
                                            <option value="professionnel" {{ old('profile_type') == 'professionnel' ? 'selected' : '' }}>Professionnel</option>
                                            <option value="association" {{ old('profile_type') == 'association' ? 'selected' : '' }}>Association</option>
                                        </select>
                                    </div>
                                    @error('profile_type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="register-label">Mot de passe</label>
                                    <div class="register-input-wrap">
                                        <i class="bi bi-lock register-input-icon"></i>
                                        <input id="password"
                                               type="password"
                                               name="password"
                                               class="register-input @error('password') is-invalid @enderror"
                                               required
                                               autocomplete="new-password"
                                               placeholder="Minimum 10 caractères">
                                    </div>
                                @if($errors->has('password'))
    <div class="password-errors mt-2">
        @foreach($errors->get('password') as $error)
            <div class="password-error-item">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ $error }}</span>
            </div>
        @endforeach
    </div>
@endif
                                </div>

                                <div class="col-md-6">
                                    <label for="password-confirm" class="register-label">Confirmation</label>
                                    <div class="register-input-wrap">
                                        <i class="bi bi-lock-fill register-input-icon"></i>
                                        <input id="password-confirm"
                                               type="password"
                                               name="password_confirmation"
                                               class="register-input"
                                               required
                                               autocomplete="new-password"
                                               placeholder="Confirmez">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="register-terms">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="accept-terms"
                                   name="accept_terms"
                                   required>

                            <label for="accept-terms">
                                J’accepte les
                                <a href="{{ route('cgv') }}" target="_blank">Conditions Générales de Vente</a>.
                            </label>
                        </div>

                        @error('accept_terms')
                            <div class="invalid-feedback d-block mb-3">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="register-submit">
                            Créer mon compte
                            <i class="bi bi-arrow-right-short"></i>
                        </button>
                    </form>

                    <div class="register-footer">
                        Déjà inscrit ?
                        <a href="{{ route('login') }}">Se connecter</a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --reg-indigo: #4f46e5;
    --reg-indigo-dark: #312e81;
    --reg-indigo-soft: #eef2ff;
    --reg-text: #0f172a;
    --reg-muted: #64748b;
    --reg-border: #e2e8f0;
}
.password-errors {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.password-error-item {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 10px 12px;
    border-radius: 14px;
    background: rgba(239, 68, 68, 0.08);
    border: 1px solid rgba(239, 68, 68, 0.15);
    color: #dc2626;
    font-size: 0.84rem;
    font-weight: 600;
    line-height: 1.4;
}

.password-error-item i {
    margin-top: 2px;
    flex-shrink: 0;
}
.register-page {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    background:
        radial-gradient(circle at top left, rgba(79,70,229,.10), transparent 34%),
        radial-gradient(circle at bottom right, rgba(99,102,241,.10), transparent 34%),
        #f8fafc;
}

.register-glow {
    position: absolute;
    border-radius: 999px;
    filter: blur(90px);
    opacity: .55;
}

.register-glow-1 {
    width: 320px;
    height: 320px;
    background: #6366f1;
    top: -120px;
    left: -120px;
}

.register-glow-2 {
    width: 280px;
    height: 280px;
    background: #818cf8;
    right: -120px;
    bottom: -120px;
}

.register-card {
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,.86);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,.75);
    border-radius: 34px;
    padding: 38px;
    box-shadow:
        0 24px 70px rgba(15,23,42,.10),
        inset 0 1px 0 rgba(255,255,255,.75);
}

.register-header {
    margin-bottom: 28px;
}

.register-icon {
    width: 68px;
    height: 68px;
    border-radius: 24px;
    margin: 0 auto 18px;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.7rem;
    box-shadow: 0 16px 35px rgba(79,70,229,.25);
}

.register-header h1 {
    font-size: 2rem;
    font-weight: 900;
    color: var(--reg-text);
    letter-spacing: -1px;
    margin-bottom: 8px;
}

.register-header p {
    color: var(--reg-muted);
    font-size: .95rem;
    margin: 0;
}

.register-google-btn {
    height: 58px;
    width: 100%;
    border-radius: 18px;
    background: white;
    border: 1px solid var(--reg-border);
    color: #111827;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    text-decoration: none;
    font-weight: 800;
    transition: .2s ease;
}

.register-google-btn:hover {
    color: #111827;
    transform: translateY(-2px);
    box-shadow: 0 12px 26px rgba(15,23,42,.08);
}

.google-icon {
    width: 38px;
    height: 38px;
    border-radius: 14px;
    background: #fff4f2;
    color: #ea4335;
    display: flex;
    align-items: center;
    justify-content: center;
}

.register-divider {
    position: relative;
    text-align: center;
    margin: 30px 0;
}

.register-divider::before {
    content: "";
    position: absolute;
    inset: 50% 0 auto 0;
    height: 1px;
    background: var(--reg-border);
}

.register-divider span {
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,.95);
    padding: 0 14px;
    color: var(--reg-muted);
    font-size: .82rem;
    font-weight: 700;
}

.register-section {
    margin-bottom: 28px;
}

.register-section-title {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--reg-indigo-dark);
    font-weight: 900;
    font-size: .95rem;
    margin-bottom: 16px;
}

.register-label {
    font-size: .82rem;
    font-weight: 800;
    color: var(--reg-text);
    margin-bottom: 8px;
}

.register-label span {
    color: var(--reg-muted);
    font-weight: 600;
}

.register-input-wrap {
    position: relative;
}

.register-input-icon {
    position: absolute;
    left: 17px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 1rem;
    pointer-events: none;
}

.register-input {
    width: 100%;
    height: 56px;
    border-radius: 18px;
    border: 1px solid var(--reg-border);
    background: rgba(255,255,255,.92);
    padding: 0 16px 0 48px;
    color: var(--reg-text);
    font-size: .95rem;
    transition: .2s ease;
}

.register-select {
    appearance: auto;
}

.register-input:focus {
    outline: none;
    border-color: var(--reg-indigo);
    box-shadow: 0 0 0 4px rgba(79,70,229,.12);
}

.register-input::placeholder {
    color: #a1a1aa;
}

.register-terms {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background: #f8fafc;
    border: 1px solid var(--reg-border);
    border-radius: 18px;
    padding: 14px;
    margin-bottom: 22px;
}

.register-terms input {
    margin-top: 3px;
    width: 18px;
    height: 18px;
    flex-shrink: 0;
}

.register-terms label {
    color: var(--reg-muted);
    font-size: .86rem;
    line-height: 1.4;
}

.register-terms a {
    color: var(--reg-indigo);
    font-weight: 800;
    text-decoration: none;
}

.register-submit {
    width: 100%;
    height: 58px;
    border: none;
    border-radius: 18px;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: white;
    font-weight: 900;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 16px 32px rgba(79,70,229,.24);
    transition: .25s ease;
}

.register-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 40px rgba(79,70,229,.30);
}

.register-footer {
    text-align: center;
    margin-top: 26px;
    color: var(--reg-muted);
    font-size: .9rem;
}

.register-footer a {
    color: var(--reg-indigo);
    font-weight: 900;
    text-decoration: none;
}

.invalid-feedback {
    font-size: .78rem;
}

@media (max-width: 576px) {
    .register-card {
        padding: 26px 20px;
        border-radius: 28px;
    }

    .register-header h1 {
        font-size: 1.65rem;
    }

    .register-icon {
        width: 58px;
        height: 58px;
        border-radius: 20px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('register-form');
    const termsCheckbox = document.getElementById('accept-terms');

    form?.addEventListener('submit', function (e) {
        if (!termsCheckbox.checked) {
            e.preventDefault();
            termsCheckbox.classList.add('is-invalid');
            termsCheckbox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    termsCheckbox?.addEventListener('change', function () {
        if (this.checked) {
            this.classList.remove('is-invalid');
        }
    });
});
</script>
@endpush