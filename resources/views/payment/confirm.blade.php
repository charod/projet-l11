@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4>Paiement confirmé</h4>
        </div>
        <div class="card-body">
            @if(isset($transaction) && $transaction)
                <div class="alert alert-success">
                    <h5><i class="bi bi-check-circle"></i> Paiement réussi !</h5>
                    <p>Article : <strong>{{ $transaction->article->name ?? 'Non spécifié' }}</strong></p>
                    <p>Montant total payé : {{ number_format($transaction->amount / 100, 2, ',', ' ') }} €</p>
@if($transaction->shipping_method == 'standard')
    <p>Montant payé pour la livraison : 5 €</p>
@else
    <p>Frais de livraison : 10 €</p>
@endif
                    <p>Adresse de livraison : 
                        {{ $transaction->shipping_address }}, 
                        {{ $transaction->shipping_postal_code }} 
                        {{ $transaction->shipping_city }}, 
                        {{ $transaction->shipping_country }}
                    </p>
                </div>

                <div class="alert alert-info">
                    <h5>Code de validation</h5>
                    <div class="display-4 text-center my-4">
                        {{ $transaction->validation_code ?? 'N/A' }}
                    </div>
                    <p class="text-muted">Donnez ce code au vendeur pour valider la transaction.</p>
                </div>

                <div class="d-flex">
                 @if(isset($conversation))
    <a href="{{ route('messages.show_conversation', ['conversation' => $conversation->id]) }}" 
       class="btn btn-info me-2">
        <i class="bi bi-chat-dots me-2"></i> Voir la conversation
    </a>
@endif
                    
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                        <i class="bi bi-grid me-2"></i> Retour aux articles
                    </a>
                </div>
            @else
                <div class="alert alert-danger">
                    <h5><i class="bi bi-exclamation-triangle"></i> Erreur de confirmation</h5>
                    <p>Les détails de la transaction ne sont pas disponibles.</p>
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                        <i class="bi bi-grid me-2"></i> Retour aux articles
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection