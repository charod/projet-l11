@extends('layouts.app2')

@section('content')
<div class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary mb-2">Notre histoire</span>
                <h1 class="display-4 fw-bold mb-4">L'OkazDuCoin : Bien plus qu'une simple plateforme.</h1>
                <p class="lead text-muted">
                    Né d'une envie de consommer autrement, L'OkazDuCoin est la destination privilégiée de ceux qui croient que les objets ont plusieurs vies.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg rounded-pill px-4">Nous rejoindre</a>
                    <a href="#vision" class="btn btn-outline-dark btn-lg rounded-pill px-4">Notre vision</a>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&q=80&w=800" 
                         alt="Communauté" class="img-fluid rounded-4 shadow-lg">
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 m-3 shadow rounded-4 d-none d-md-block">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-heart-fill text-danger fs-4"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Communauté active</h6>
                                <small class="text-muted">Partage et bienveillance</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 text-center py-5" id="vision">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100 border-bottom border-primary border-4">
                    <i class="bi bi-recycle fs-1 text-primary mb-3"></i>
                    <h4 class="fw-bold">Écologique</h4>
                    <p class="text-muted small">Réduire le gaspillage en favorisant la seconde main plutôt que le neuf.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100 border-bottom border-success border-4">
                    <i class="bi bi-piggy-bank fs-1 text-success mb-3"></i>
                    <h4 class="fw-bold">Économique</h4>
                    <p class="text-muted small">Vendez ce que vous n'utilisez plus ou échangez pour économiser chaque jour.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100 border-bottom border-info border-4">
                    <i class="bi bi-people fs-1 text-info mb-3"></i>
                    <h4 class="fw-bold">Humain</h4>
                    <p class="text-muted small">Un système de dons et d'échanges pour renforcer les liens entre voisins.</p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-center mb-4">Pourquoi "L'Okazcoin" ?</h2>
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                    <p>
                        Tout a commencé par un placard trop plein. Nous avons réalisé que nous possédions des trésors dont nous ne nous servions plus, alors que d'autres en avaient besoin juste à côté de chez nous. 
                    </p>
                    <p class="mb-4">
                        <strong>L'Okazcoin</strong> a été conçu pour simplifier ces transitions. Nous avons voulu créer un espace où l'on ne se contente pas de "vendre", mais où l'on peut aussi <strong>échanger</strong> (un troc direct) ou <strong>donner</strong> généreusement.
                    </p>
                    <blockquote class="border-start border-4 border-primary ps-4 my-4 py-2 bg-light rounded-2">
                        <p class="fst-italic mb-0">"Notre mission est de rendre l'économie circulaire accessible à tous, sans tracas et en toute sécurité."</p>
                    </blockquote>
                    <p>
                        Aujourd'hui, l'OkazuCoin grandit grâce à vous. Chaque annonce publiée est un pas de plus vers une consommation plus responsable et une communauté plus solidaire.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-primary rounded-4 p-5 mt-5 text-center text-white shadow-lg">
            <h2 class="fw-bold mb-3">Prêt à donner une seconde vie à vos objets ?</h2>
            <p class="mb-4 opacity-75">Rejoignez des milliers de membres et commencez à vendre ou échanger dès maintenant.</p>
            <a href="{{ route('login') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary">C'est parti !</a>
        </div>
    </div>
</div>
@endsection