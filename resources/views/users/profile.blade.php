@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header">Mon Profil</div>
        <div class="card-body">
           <p>
    Nom d'utilisateur: {{ $user->name }} 
    @if ($user->is_kyc_verified)
        <span class="badge bg-success" title="Compte vérifié">
            <i class="bi bi-patch-check-fill"></i> Vérifié
        </span>
    @endif
</p>
            <p><strong>Email :</strong> {{ $user->email }}</p>

            @if($user->stripe_account_id)
                <p><strong>Compte Stripe connecté :</strong> {{ $user->stripe_account_id }}</p>
                <a href="{{ route('stripe.connect') }}" class="btn btn-outline-secondary">
                    Mettre à jour mes informations Stripe
                </a>
            @else
                <a href="{{ route('stripe.connect') }}" class="btn btn-primary">
                    Connecter mon compte Stripe
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
