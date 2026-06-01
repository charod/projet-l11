@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Mes Publicités & Abonnements</h1>
        @if(!auth()->user()->advertisements()->where('is_active', true)->exists())
            <a href="{{ route('ads.create') }}" class="btn btn-primary btn-sm">Créer une publicité</a>
        @endif
    </div>

    @foreach($ads as $ad)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <img src="{{ asset('storage/' . $ad->image_path) }}" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                </div>
                <div class="col-md-6">
                    <h5 class="mb-1">{{ $ad->title }}</h5>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge me-2" style="background-color: {{ $ad->bg_color }}">{{ $ad->type }}</span>
                        @if($ad->is_live)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-secondary">Inactif / Expiré</span>
                        @endif
                    </div>
                    <p class="small text-muted mb-0">
                        <i class="bi bi-calendar-event"></i> Expire le : {{ $ad->expires_at ? $ad->expires_at->format('d/m/Y') : 'N/A' }}
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('ads.edit', $ad->id) }}" class="btn btn-outline-secondary btn-sm">Modifier le visuel</a>
                    
                    @if(auth()->user()->subscribed('ads_subscription'))
                        <form action="{{ route('ads.stop') }}" method="POST" class="d-inline" onsubmit="return confirm('Arrêter le renouvellement automatique ?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Stopper l'abonnement</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection