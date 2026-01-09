@extends('layouts.app2')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bon de livraison #{{ $shipping->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .address-box { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; }
        .tracking { background: #f8f9fa; padding: 10px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Bon de livraison</h2>
        <p>N° {{ $shipping->id }} - {{ now()->format('d/m/Y') }}</p>
    </div>

    <div class="row">
        <div class="address-box" style="width: 48%; float: left;">
            <h4>Destinataire</h4>
            <p>{{ $shipping->order->buyer->name }}</p>
            <p>{{ $shipping->shipping_address }}</p>
            <p>{{ $shipping->shipping_postal_code }} {{ $shipping->shipping_city }}</p>
            <p>{{ $shipping->shipping_country }}</p>
        </div>

        <div class="address-box" style="width: 48%; float: right;">
            <h4>Expéditeur</h4>
            <p>{{ $shipping->order->seller->name }}</p>
            <p>[Votre adresse]</p>
            <p>[Code postal et ville]</p>
        </div>
    </div>

    <div style="clear: both;"></div>

    <div class="tracking">
        <p><strong>Transporteur:</strong> {{ strtoupper($shipping->provider) }}</p>
        <p><strong>Service:</strong> {{ $shipping->carrier_service }}</p>
        <p><strong>Numéro de suivi:</strong> {{ $shipping->tracking_number }}</p>
    </div>

    <div style="margin-top: 30px;">
        <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $shipping->order->article->name ?? 'Article inconnu' }}</td>

                    <td>{{ number_format($shipping->order->total_amount, 2, ',', ' ') }} €</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
@endsection