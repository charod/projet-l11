<!-- resources/views/auth/register.blade.php -->
@extends('layouts.app2')
@section('content')
<div class="container">

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>
               
                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="username" class="col-md-4 col-form-label text-md-right">{{ __('Username') }}</label>

                            <div class="col-md-6">
                                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username">

                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="phone" class="col-md-4 col-form-label text-md-right">{{ __('Phone') }}</label>

                            <div class="col-md-6">
                                <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" autocomplete="phone">

                                @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
   <div class="form-group row">
    <label for="profile_type" class="col-md-4 col-form-label text-md-right">{{ __('Profile Type') }}</label>
    
    <div class="col-md-6">
        <select id="profile_type" name="profile_type" class="form-control @error('profile_type') is-invalid @enderror" required>
            <option value="particulier" {{ old('profile_type') == 'particulier' ? 'selected' : '' }}>{{ __('Particulier') }}</option>
            <option value="professionnel" {{ old('profile_type') == 'professionnel' ? 'selected' : '' }}>{{ __('Professionel') }}</option>
        </select>
        
        @error('profile_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>


                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                      <!-- Conditions d'utilisation -->
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="accept-terms" name="accept_terms" required>
    <label class="form-check-label" for="accept-terms">
        J'accepte les <a href="{{ route('cgv') }}" target="_blank" class="fw-bold">conditions générales de vente</a> *
    </label>
    <div class="invalid-feedback" id="terms-error">
        Vous devez accepter les conditions générales pour continuer
    </div>
</div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('payment-form');
    const termsCheckbox = document.getElementById('accept-terms');
    const termsError = document.getElementById('terms-error');
    
    // Validation avant soumission
    form.addEventListener('submit', function(e) {
        if (!termsCheckbox.checked) {
            e.preventDefault();
            
            // Affichage de l'erreur
            termsCheckbox.classList.add('is-invalid');
            termsError.style.display = 'block';
            
            // Scroll vers l'erreur
            termsCheckbox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Animation pour attirer l'attention
            termsCheckbox.focus();
            let attempts = 0;
            const shakeInterval = setInterval(() => {
                termsError.style.transform = `translateX(${attempts % 2 === 0 ? '5px' : '-5px'})`;
                attempts++;
                if (attempts > 6) {
                    clearInterval(shakeInterval);
                    termsError.style.transform = '';
                }
            }, 50);
        }
    });
    
    // Réinitialiser l'erreur quand on coche
    termsCheckbox.addEventListener('change', function() {
        if (this.checked) {
            this.classList.remove('is-invalid');
            termsError.style.display = 'none';
        }
    });
    
    // Option: Ouvrir les CGV dans un modal si on clique sur le lien
    document.querySelector('a[href="{{ route('cgv') }}"]').addEventListener('click', function(e) {
        if (!termsCheckbox.checked) {
            e.preventDefault();
            // Ici vous pourriez ouvrir un modal avec les CGV
            alert("Veuillez lire attentivement nos conditions générales avant de continuer");
            window.open(this.href, '_blank');
        }
    });
});
</script>
@endsection
@section('styles')
<style>
/* Style pour l'erreur */
.invalid-feedback {
    display: none;
    color: #dc3545;
    font-size: 0.875em;
    margin-top: 0.25rem;
}

.is-invalid {
    border-color: #dc3545 !important;
}

/* Animation */
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.shake-error {
    animation: shake 0.4s ease-in-out;
}
</style>
@endsection