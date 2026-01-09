@extends('layouts.app2')

@section('title', 'Mentions légales - OkazDuCoin')

@section('content')
<div class="container my-5">
    <a href="{{ url()->previous() }}" class="text-decoration-none text-muted d-flex align-items-center mb-3">
        <i class="bi bi-arrow-left me-2"></i> Retour
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h1 class="text-center mb-4" style="color:#e74545;">Mentions légales</h1>

            <h4 class="mt-4">Éditeur du site</h4>
            <p><strong>OkazDuCoin</strong><br>
            Email : contact@okazducoin.com<br>
            Directeur de la publication : [Ton nom / Raison sociale]<br>
            Siège social : [Ton adresse complète]<br>
            SIRET : [à compléter]<br>
            Numéro de TVA intracommunautaire : [si applicable]</p>

            <h4 class="mt-4">Hébergement</h4>
            <p>Hostinger International Ltd.<br>
            61 Lordou Vironos Street, 6023 Larnaca, Chypre<br>
            Site web : <a href="https://www.hostinger.fr" target="_blank">www.hostinger.fr</a></p>

            <h4 class="mt-4">Propriété intellectuelle</h4>
            <p>L’ensemble du contenu du site (textes, images, logo, charte graphique, base de données, etc.)
            est la propriété exclusive d’OkazDuCoin, sauf mention contraire. Toute reproduction ou utilisation
            non autorisée est strictement interdite.</p>

            <h4 class="mt-4">Contact</h4>
            <p>Pour toute question, vous pouvez contacter notre équipe via l’adresse :
            <a href="mailto:contact@okazducoin.com">contact@okazducoin.com</a>.</p>
        </div>
    </div>
</div>
@endsection
