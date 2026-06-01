@extends('layouts.app2')

@section('content')
<div class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success text-white mb-2 px-3 py-2 rounded-pill">Engagement Éco-responsable</span>
            <h1 class="display-5 fw-bold text-success">Agir pour la planète, <br>un échange à la fois.</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                Chaque objet que vous échangez ou vendez sur L'OkazuCoin évite la production d'un produit neuf et réduit les déchets.
            </p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center">
                    <div class="bg-success-subtle text-success rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-arrow-repeat fs-1"></i>
                    </div>
                    <h4 class="fw-bold">Réutiliser</h4>
                    <p class="small text-muted">Donner une seconde vie aux objets, c'est diviser par 10 leur empreinte carbone initiale.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center">
                    <div class="bg-info-subtle text-info rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-box-seam fs-1"></i>
                    </div>
                    <h4 class="fw-bold">Réduire</h4>
                    <p class="small text-muted">Moins de production signifie moins d'extraction de matières premières et moins d'emballages plastiques.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center">
                    <div class="bg-warning-subtle text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-truck fs-1"></i>
                    </div>
                    <h4 class="fw-bold">Localiser</h4>
                    <p class="small text-muted">Favoriser les échanges de proximité pour limiter les émissions liées au transport longue distance.</p>
                </div>
            </div>
        </div>

        <div class="row align-items-center bg-white rounded-4 shadow-sm g-0 overflow-hidden mb-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&q=80&w=800" 
                     alt="Nature" class="img-fluid h-100" style="object-fit: cover;">
            </div>
            <div class="col-lg-6 p-4 p-md-5">
                <h2 class="fw-bold mb-4">L'économie circulaire, c'est quoi ?</h2>
                <p>Contrairement au modèle "Extraire, Fabriquer, Jeter", l'économie circulaire proposée par <strong>L'Okazcoin</strong> crée une boucle vertueuse :</p>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span><strong>Plus de durabilité :</strong> Les produits circulent au lieu de dormir dans un tiroir.</span>
                    </li>
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span><strong>Moins de déchets :</strong> Nous luttons contre l'obsolescence programmée.</span>
                    </li>
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span><strong>Zéro gaspillage :</strong> Le don et l'échange permettent de vider ses placards sans rien jeter.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="bg-dark text-white rounded-4 p-4 p-md-5">
            <div class="row">
                <div class="col-lg-4">
                    <h3 class="fw-bold text-success mb-3">Nos conseils éco-gestes</h3>
                    <p class="opacity-75">Vendre responsable, c'est aussi soigner son envoi.</p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="d-flex gap-3 align-items-start">
                                <i class="bi bi-patch-check fs-4 text-success"></i>
                                <div>
                                    <h6 class="mb-1">Colis de récup'</h6>
                                    <p class="small opacity-75">Réutilisez vos vieux cartons de livraison pour vos envois.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex gap-3 align-items-start">
                                <i class="bi bi-geo-alt fs-4 text-success"></i>
                                <div>
                                    <h6 class="mb-1">Main propre</h6>
                                    <p class="small opacity-75">Privilégiez la rencontre physique quand c'est possible.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection