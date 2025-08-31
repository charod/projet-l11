@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">
                <i class="bi bi-truck"></i> Suivi de votre commande
            </h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="h6">Informations d'expédition</h3>
                    <ul class="list-unstyled">
                        <li><strong>Transporteur:</strong> {{ ucfirst($shipping->provider) }}</li>
                        <li><strong>Service:</strong> {{ $shipping->carrier_service }}</li>
                        <li><strong>N° de suivi:</strong> {{ $shipping->tracking_number }}</li>
                        <li><strong>Statut:</strong> {{ $shipping->status }}</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h3 class="h6">Adresse de livraison</h3>
                    <address>
                        {{ $shipping->shipping_address }}<br>
                        {{ $shipping->shipping_postal_code }} {{ $shipping->shipping_city }}<br>
                        {{ $shipping->shipping_country }}
                    </address>
                </div>
            </div>

            <div class="mt-4">
                @if(strtolower($shipping->provider) === 'boxtal')
                    <a href="{{ $shipping->label_url }}" 
                       class="btn btn-outline-primary"
                       target="_blank">
                       <i class="bi bi-file-pdf"></i> Voir l'étiquette d'expédition
                    </a>
                @endif

                <a href="{{ route('articles.show', $shipping->order->article_id) }}" 
                   class="btn btn-primary">
                   <i class="bi bi-arrow-left"></i> Retour à l'article
                </a>
            </div>
        </div>
    </div>
</div>
@endsection