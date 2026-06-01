@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center text-center mb-5">
        <div class="col-lg-8">
            <h1 class="fw-bold display-5">Espace Presse</h1>
            <p class="lead text-muted">Vous souhaitez parler de L'OkazDuCoin ? Retrouvez ici nos communiqués, nos visuels et nos contacts.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h4 class="fw-bold mb-3"><i class="bi bi-download text-primary me-2"></i>Kit Media</h4>
                <p class="small text-muted">Téléchargez nos logos, photos de l'équipe et captures d'écran de l'application en haute résolution.</p>
                <div class="mt-auto">
                    <a href="#" class="btn btn-outline-primary rounded-pill">Télécharger le ZIP (12 Mo)</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-primary text-white">
                <h4 class="fw-bold mb-3">Contact Presse</h4>
                <p class="small opacity-75">Pour toute demande d'interview, reportage ou partenariat media, notre équipe est à votre écoute.</p>
                <div class="mt-auto">
                    <a href="mailto:presse@okazcoin.com" class="text-white fw-bold fs-5 text-decoration-none">
                        <i class="bi bi-envelope-fill me-2"></i>presse@okazcoin.com
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 p-4 bg-light rounded-4">
        <h5 class="fw-bold mb-3">L'OkazuCoin en bref :</h5>
        <ul class="text-muted mb-0">
            <li><strong>Lancement :</strong> {{ date('Y') }}</li>
            <li><strong>Concept :</strong> Plateforme collaborative de vente, don et échange d'articles de seconde main.</li>
            <li><strong>Mission :</strong> Démocratiser l'économie circulaire et réduire l'empreinte carbone des particuliers.</li>
        </ul>
    </div>
</div>
@endsection