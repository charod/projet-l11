@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-primary fw-bold"><i class="bi bi-gavel me-2"></i> Mes litiges</h1>
    <p class="lead text-muted">Voici la liste de tous les litiges dans lesquels vous êtes impliqué(e), en tant qu'acheteur ou vendeur.</p>

    @if($disputes->isEmpty())
        <div class="alert alert-info text-center py-5 rounded-3 shadow-sm">
            <h4 class="alert-heading"><i class="fas fa-info-circle me-2"></i> Tout est calme !</h4>
            <p>Vous n'avez aucun litige en cours ou résolu. Si vous rencontrez un problème avec une commande, vous pouvez ouvrir un litige depuis la page des détails de la commande.</p>
        </div>
    @else
        <div class="row row-cols-1 g-4">
            @foreach($disputes as $dispute)
                <div class="col">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-dark">
                                    <i class="bi bi-file-earmark-text me-2"></i> Litige #{{ $dispute->id }}
                                </h5>
                                
                                {{-- Badge de statut --}}
                                @if($dispute->status === 'open')
                                    <span class="badge bg-danger fs-6 py-2 px-3 rounded-pill">En cours</span>
                                @elseif($dispute->status === 'resolved')
                                    <span class="badge bg-success fs-6 py-2 px-3 rounded-pill">Résolu</span>
                                @endif
                            </div>

                            {{-- Informations principales --}}
                            <p class="card-text mb-1">
                                <strong class="text-muted">Commande :</strong> 
                                @if($dispute->order && $dispute->order->article)
                                    <a href="{{ route('user.orders.show', $dispute->order->id) }}" class="text-decoration-none text-primary">
                                        {{ $dispute->order->article->name }}
                                    </a>
                                @else
                                    <span class="text-danger">Commande introuvable</span>
                                @endif
                            </p>
                            <p class="card-text mb-1">
                                <strong class="text-muted">Partie adverse :</strong>
                                @php
                                    $otherUser = ($dispute->user_id === Auth::id()) ? $dispute->seller : $dispute->user;
                                @endphp
                                @if($otherUser)
                                    <span class="text-dark">{{ $otherUser->name }}</span>
                                @else
                                    <span class="text-danger">Utilisateur supprimé</span>
                                @endif
                            </p>
                            <p class="card-text mb-3"><strong class="text-muted">Date de création :</strong> {{ $dispute->created_at->isoFormat('LL') }}</p>

                            <hr>
                            
                            {{-- Bouton d'action --}}
                            <div class="text-end">
                                <a href="{{ route('disputes.show', $dispute->id) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i> Voir les détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $disputes->links() }}
        </div>
    @endif
</div>
@endsection