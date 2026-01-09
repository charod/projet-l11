@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Bon de livraison #{{ $shipping->id }}</h4>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Destinataire</h5>
                    <address>
                        <strong>{{ $shipping->order->buyer->name }}</strong><br>
                        {{ $shipping->shipping_address }}<br>
                        {{ $shipping->shipping_postal_code }} {{ $shipping->shipping_city }}<br>
                        {{ $shipping->shipping_country }}
                    </address>
                </div>
                <div class="col-md-6">
                    <h5>Expéditeur</h5>
                    <address>
                        <strong>{{ $shipping->order->seller->name }}</strong><br>
                        [Votre adresse]<br>
                        [Votre code postal et ville]
                    </address>
                </div>
            </div>

            <div class="alert alert-info">
                <h5><i class="bi bi-truck"></i> Informations d'expédition</h5>
                <p>Transporteur: <strong>{{ strtoupper($shipping->provider) }}</strong></p>
                <p>Service: <strong>{{ $shipping->carrier_service }}</strong></p>
                <p>Numéro de suivi: <strong>{{ $shipping->tracking_number }}</strong></p>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('shipping.pdf', $shipping) }}" 
                   class="btn btn-primary">
                   <i class="bi bi-download"></i> Télécharger le PDF
                </a>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                    Retour aux articles
                </a>
            </div>
        </div>
    </div>
</div>
@endsection