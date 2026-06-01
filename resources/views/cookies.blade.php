@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-4">Gestion des Cookies</h1>
            
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <p>Lors de votre navigation sur <strong>L'OkazDuCoin</strong>, des cookies sont déposés sur votre navigateur pour améliorer votre expérience.</p>
                
                <h5 class="fw-bold mt-4">1. Qu'est-ce qu'un cookie ?</h5>
                <p class="small text-muted">Un cookie est un petit fichier texte stocké sur votre ordinateur qui permet de mémoriser vos préférences (connexion automatique, panier, filtres de recherche).</p>

                <h5 class="fw-bold mt-4">2. Quels cookies utilisons-nous ?</h5>
                <ul class="small text-muted">
                    <li><strong>Cookies techniques (Obligatoires) :</strong> Ils permettent de rester connecté à votre compte.</li>
                    <li><strong>Cookies de mesure d'audience :</strong> Ils nous aident à comprendre comment vous utilisez le site pour l'améliorer.</li>
                    <li><strong>Cookies de réseaux sociaux :</strong> Ils permettent de partager des annonces sur Facebook ou Twitter.</li>
                </ul>

                <div class="alert alert-info mt-4 rounded-4 border-0">
                    <p class="mb-0 small"><i class="bi bi-info-circle-fill me-2"></i>Vous pouvez configurer votre navigateur pour bloquer ces cookies, mais certaines fonctionnalités du site risquent de ne plus fonctionner correctement.</p>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary rounded-pill px-4">Modifier mes préférences</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection