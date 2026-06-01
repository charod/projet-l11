<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture - Commande #{{ $order->id }}</title>
    <!-- Bootstrap Icons pour les icônes (compatible PDF avec la plupart des générateurs) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif; /* Police sûre pour PDF avec accents */
            font-size: 14px;
            color: #333;
            margin: 40px;
            line-height: 1.6;
        }
        .header {
            border-bottom: 3px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #007bff;
            margin: 0;
        }
        .header p {
            font-size: 14px;
            margin: 8px 0 0;
            color: #555;
        }
        table.parties {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        table.parties td {
            border: none;
            vertical-align: top;
            padding: 0;
        }
        .party-title {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .party-title.client { color: #007bff; }
        .party-title.vendeur { color: #28a745; }
        .party-info {
            line-height: 1.8;
            font-size: 14px;
        }
        .party-info .info-line {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 8px;
        }
        .party-info i {
            font-size: 18px;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .party-info .client i { color: #007bff; }
        .party-info .vendeur i { color: #28a745; }
        .party-info strong {
            font-weight: 600;
            color: #555;
            min-width: 60px;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin: 40px 0;
        }
        table.items th {
            background: #007bff;
            color: #fff;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        table.items td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        table.items .price {
            text-align: right;
            font-weight: 600;
            color: #007bff;
        }
        .total-box {
            float: right;
            width: 350px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .total-box table {
            width: 100%;
            border: none;
        }
        .total-box td {
            padding: 8px 0;
            border: none;
        }
        .total-box .total-row {
            font-size: 20px;
            font-weight: 700;
            color: #007bff;
            border-top: 2px solid #ddd;
            padding-top: 15px;
            margin-top: 10px;
        }
        @media print {
            body { margin: 20px; }
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <h1>FACTURE - Commande #{{ $order->id }}</h1>
        <p>Date : {{ $order->created_at->format('d/m/Y') }}</p>
    </div>

    <!-- Client & Vendeur côte à côte -->
    <table class="parties">
        <tr>
            <!-- Client -->
            <td style="width: 50%;">
                <div class="party-title client">
                    <i class="bi bi-person-circle"></i> Client
                </div>
                <div class="party-info client">
                    <div class="info-line">
                        <i class="bi bi-person"></i>
                        <div>
                            <strong>Nom</strong><br>
                            {{ $order->user->name ?? 'Non spécifié' }}
                        </div>
                    </div>
                    <div class="info-line">
                        <i class="bi bi-envelope"></i>
                        <div>
                            <strong>Email</strong><br>
                            {{ $order->user->email ?? 'Non spécifié' }}
                        </div>
                    </div>
                    <div class="info-line">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <strong>Adresse</strong><br>
                            {{ $order->user->address_line1 ?? 'Non spécifiée' }}<br>
                            {{ $order->user->address_line2 ?? '' }}
                            {{ $order->user->postal_code ?? '' }} {{ $order->user->city_name ?? '' }}
                        </div>
                    </div>
                    @if($order->user->phone)
                        <div class="info-line">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <strong>Téléphone</strong><br>
                                {{ $order->user->phone }}
                            </div>
                        </div>
                    @endif
                </div>
            </td>

            <!-- Vendeur -->
            <td style="width: 50%; text-align: right;">
                <div class="party-title vendeur" style="justify-content: flex-end;">
                    Vendeur <i class="bi bi-store"></i>
                </div>
                <div class="party-info vendeur" style="text-align: right;">
                    <div class="info-line" style="flex-direction: row-reverse; gap: 10px;">
                        <i class="bi bi-person"></i>
                        <div style="text-align: right;">
                            <strong>Nom</strong><br>
                            {{ $order->seller->name ?? 'Non spécifié' }}
                        </div>
                    </div>
                    <div class="info-line" style="flex-direction: row-reverse; gap: 10px;">
                        <i class="bi bi-envelope"></i>
                        <div style="text-align: right;">
                            <strong>Email</strong><br>
                            {{ $order->seller->email ?? 'Non spécifié' }}
                        </div>
                    </div>
                    <div class="info-line" style="flex-direction: row-reverse; gap: 10px;">
                        <i class="bi bi-geo-alt"></i>
                        <div style="text-align: right;">
                            <strong>Adresse</strong><br>
                            {{ $order->seller->address_line1 ?? 'Non spécifiée' }}<br>
                            {{ $order->seller->address_line2 ?? '' }}
                            {{ $order->seller->postal_code ?? '' }} {{ $order->seller->city_name ?? '' }}
                        </div>
                    </div>
                    @if($order->seller->phone)
                        <div class="info-line" style="flex-direction: row-reverse; gap: 10px;">
                            <i class="bi bi-telephone"></i>
                            <div style="text-align: right;">
                                <strong>Téléphone</strong><br>
                                {{ $order->seller->phone }}
                            </div>
                        </div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- Articles -->
    <table class="items">
        <thead>
            <tr>
                <th>Désignation</th>
                <th style="text-align: right;">Prix</th>
            </tr>
        </thead>
        <tbody>
            @php $subtotal = 0; @endphp
            @foreach($order->items as $item)
                @php
                    $lineTotal = $item->price * $item->quantity;
                    $subtotal += $lineTotal;
                @endphp
                <tr>
                    <td>{{ $item->article->name ?? 'Article inconnu' }}</td>
                    <td style="text-align: right;">{{ number_format($item->price, 2) }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Résumé -->
    <div class="total-box">
        <table style="border: none;">
            <tr style="border: none;">
                <td style="border: none;">Livraison :</td>
                <td style="border: none; text-align: right;">{{ number_format($order->shipping_cost ?? 0, 2) }} €</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;" class="text-primary">Frais de service :</td>
                <td style="border: none; text-align: right;" class="text-primary">{{ number_format(($order->transaction->service_fee ?? 0) / 100, 2) }} €</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;" class="text-primary">TVA :</td>
                <td style="border: none; text-align: right;" class="text-primary">{{ number_format(($order->tax_amount ?? $order->total_amount * 0.2 / 100), 2) }} €</td>
            </tr>
            <tr style="border: none; font-weight: bold; font-size: 18px;">
                <td style="border: none; padding-top: 10px;">Total :</td>
                <td style="border: none; text-align: right; padding-top: 10px;">{{ number_format($order->total_amount / 100, 2) }} €</td>
            </tr>
        </table>
    </div>
</body>
</html>