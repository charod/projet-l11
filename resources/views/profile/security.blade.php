@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Sécurité du compte</h5>
        </div>
        <div class="card-body">
            <h6 class="fw-bold">Authentification à deux facteurs (2FA)</h6>
            <p>
                L’authentification à deux facteurs ajoute une couche de sécurité supplémentaire 
                à votre compte en vous demandant un code unique en plus de votre mot de passe.
            </p>

            @if (auth()->user()->two_factor_secret)
                {{-- Si activée --}}
                <div class="alert alert-success">
                    ✅ 2FA activée
                </div>

                {{-- QR Code --}}
                <div class="mb-3">
                    <p>Scannez ce QR Code avec Google Authenticator :</p>
                    {!! auth()->user()->twoFactorQrCodeSvg() !!}
                </div>

                {{-- Codes de récupération --}}
                <div class="mb-3">
                    <p><strong>Codes de récupération :</strong></p>
                    <ul>
                        @foreach (json_decode(decrypt(auth()->user()->two_factor_recovery_codes), true) as $code)
                            <li><code>{{ $code }}</code></li>
                        @endforeach
                    </ul>
                </div>

                <form method="POST" action="{{ route('two-factor.disable') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-shield-x me-2"></i> Désactiver 2FA
                    </button>
                </form>
            @else
                {{-- Si désactivée --}}
                <div class="alert alert-warning">
                    ⚠️ 2FA non activée
                </div>

                <form method="POST" action="{{ route('two-factor.enable') }}">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-shield-check me-2"></i> Activer 2FA
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
