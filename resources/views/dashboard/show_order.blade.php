@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg p-4">
        {{-- En-tête de la facture --}}
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h1 class="h2 text-primary fw-bold">FACTURE</h1>
            <div class="text-end">
                <p class="mb-0 fw-bold">Commande #{{ $order->id }}</p>
                <p class="text-muted mb-0">Date de la commande: {{ $order->created_at->format('d/m/Y') }}</p>
                <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary mt-2">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
            </div>
        </div>

        {{-- Détails de l'acheteur et du vendeur --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <h4 class="h5 fw-bold mb-3"><i class="fas fa-user me-2 text-primary"></i> Client</h4>
                @if($order->user)
                    <p class="mb-1"><strong>Nom:</strong> {{ $order->user->name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->user->email }}</p>
                    {{-- Vous pouvez ajouter d'autres infos si disponibles (adresse, téléphone...) --}}
                @else
                    <p class="text-danger">Utilisateur non trouvé</p>
                @endif
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <h4 class="h5 fw-bold mb-3"><i class="fas fa-store me-2 text-primary"></i> Vendeur</h4>
                @if($order->seller)
                    <p class="mb-1"><strong>Nom:</strong> {{ $order->seller->name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->seller->email }}</p>
                @else
                    <p class="text-danger">Vendeur non trouvé</p>
                @endif
            </div>
        </div>

        <hr class="my-4">

 {{-- Tableau des articles --}}
<h4 class="h5 fw-bold mb-3"><i class="fas fa-list-alt me-2 text-primary"></i> Articles commandés</h4>
<div class="table-responsive mb-4">
    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th scope="col">Article</th>
                <th scope="col" class="text-end">Prix unitaire</th>
                <th scope="col" class="text-end">Quantité</th>
                <th scope="col" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $subtotal = 0;
            @endphp
            @foreach($order->items as $item)
                @php
                    $lineTotal = $item->price * $item->quantity;
                    $subtotal += $lineTotal;
                @endphp
                <tr>
                    {{-- Balise <td> pour l'article (image et nom) --}}
                    <td>
                        <div class="d-flex align-items-center">
                            {{-- Affichage de l'image de l'article --}}
                            @if($item->article && $item->article->photos->isNotEmpty())
                                <img src="{{ asset('storage/' . $item->article->photos->first()->path) }}" alt="{{ $item->article->name }}" class="img-fluid rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/placeholder.jpg') }}" alt="Image par défaut" class="img-fluid rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            @endif
                            {{-- Affichage du nom de l'article --}}
                            <span>{{ $item->article->name ?? 'Article inconnu' }}</span>
                        </div>
                    </td>
                    {{-- Balise <td> pour le prix unitaire --}}
                    <td class="text-end">{{ number_format($item->price, 2) }} €</td>
                    {{-- Balise <td> pour la quantité --}}
                    <td class="text-end">{{ $item->quantity }}</td>
                    {{-- Balise <td> pour le total de la ligne --}}
                    <td class="text-end">{{ number_format($lineTotal, 2) }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
        
        {{-- Résumé des coûts --}}
        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table table-borderless text-end">
                    <tbody>
                        <tr>
                            <td class="fw-bold">Sous-total:</td>
                            <td>{{ number_format($subtotal, 2) }} €</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Frais de livraison:</td>
                            <td>
                                @if(isset($order->shipping_cost))
                                    {{ number_format($order->shipping_cost, 2) }} €
                                @else
                                    0.00 €
                                @endif
                            </td>
                        </tr>
                        <tr class="table-primary">
                            <td class="fw-bold h4">Montant Total:</td>
                            <td class="fw-bold h4">{{ number_format($order->total_amount, 2) }} €</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Statut de la commande --}}
        <hr class="my-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="fw-bold">Statut de la commande:</span>
                @if($order->status->value === 'resolved')
                    <span class="badge bg-success py-2 px-3 ms-2">{{ ucfirst($order->status->value) }}</span>
                @else
                    <span class="badge bg-danger py-2 px-3 ms-2">{{ ucfirst($order->status->value) }}</span>
                @endif
            </div>
            {{-- Ajoutez ici des boutons pour les actions possibles si l'utilisateur est concerné --}}
        </div>
    </div>
</div>
@endsection