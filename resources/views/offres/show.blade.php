@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-4">
                    <h1 class="card-title h3 mb-0 text-center">Détails de l'Offre d'Échange #{{ $offreEchange->id }}</h1>
                </div>
                <div class="card-body p-4 p-md-5">

                    {{-- Informations Générales de l'Offre --}}
                    <div class="mb-5">
                        <h2 class="h4 border-bottom pb-2 mb-4 text-primary">Informations de l'Offre</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Proposée par :</strong> <a href="{{ route('users.select', $offreEchange->proposeur->id) }}" class="text-decoration-none">{{ $offreEchange->proposeur->name }}</a></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Destinataire :</strong> <a href="{{ route('users.select', $offreEchange->receveur->id) }}" class="text-decoration-none">{{ $offreEchange->receveur->name }}</a></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Date de l'offre :</strong> {{ $offreEchange->created_at->isoFormat('LLL') }}</p>
                            </div>
                            <div class="col-md-6">
                                @php
                                       $statusClass = [
                                            App\Enums\OffreEchangeStatus::PENDING->value => 'warning',
                                            App\Enums\OffreEchangeStatus::ACCEPTED->value => 'success',
                                            App\Enums\OffreEchangeStatus::REJECTED->value => 'danger',
                                            App\Enums\OffreEchangeStatus::CANCELLED->value => 'secondary',
                                        ][$offreEchange->status->value] ?? 'info';
                                @endphp
                                <p class="mb-1"><strong>Statut actuel :</strong> <span class="badge bg-{{ $statusClass }} fs-6 px-3 py-2">{{ $offreEchange->status->value }}</span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Détails des Articles de l'Échange --}}
                    <div class="mb-5">
                        <h2 class="h4 border-bottom pb-2 mb-4 text-primary">Articles de l'Échange</h2>
                       @include('offres.partials.offre_details_display', ['offre' => $offreEchange])
                    </div>

               {{-- Message de l'Offre --}}
                    <div class="mb-3">
                        <h2 class="h5 border-bottom pb-2 mb-3 text-primary">Message de l'Offre</h2>
                        <div class="card bg-light border-0 shadow-sm p-3 rounded-3" style="max-height: 150px; overflow-y: auto;"> {{-- Ajout de style pour la hauteur et le défilement --}}
                            <p class="card-text fst-italic mb-0">{{ $offreEchange->message ?: 'Aucun message fourni avec cette offre.' }}</p>
                        </div>
                    </div>

                    {{-- Actions pour l'Utilisateur --}}
                    <div class="d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary me-2"><i class="bi bi-arrow-left me-2"></i>Retour</a>

                        {{-- Bouton "Voir la conversation" --}}
                        @if(Auth::id() === $offreEchange->proposeur_id || Auth::id() === $offreEchange->receveur_id)
                            <a href="{{ route('exchange.get_or_create', [
                                'user' => Auth::id() === $offreEchange->proposeur_id ? $offreEchange->receveur->id : $offreEchange->proposeur->id,
                                'echange' => $offreEchange->echangeCible->id
                            ]) }}" class="btn btn-info text-white">
                                <i class="bi bi-chat-dots me-2"></i>Voir la conversation
                            </a>
                        @endif

                        @if($offreEchange->status === App\Enums\OffreEchangeStatus::PENDING)
                            @if(Auth::id() === $offreEchange->receveur_id) {{-- Si l'utilisateur est le receveur --}}
                                <form action="{{ route('offres-echange.accept', $offreEchange->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-2"></i>Accepter l'offre</button>
                                </form>
                                <form action="{{ route('offres-echange.reject', $offreEchange->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-2"></i>Refuser l'offre</button>
                                </form>
                            @elseif(Auth::id() === $offreEchange->proposeur_id) {{-- Si l'utilisateur est le proposeur --}}
                                <form action="{{ route('offres-echange.cancel', $offreEchange->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning text-white"><i class="bi bi-x-octagon me-2"></i>Annuler l'offre</button>
                                </form>
                            @endif
                        @else
                            <p class="text-muted fst-italic mb-0">Cette offre n'est plus en attente.</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection