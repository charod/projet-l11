@extends('layouts.app2') {{-- Assurez-vous d'utiliser votre layout de base --}}

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="mb-4">Sélectionnez le type d'annonce</h1>
            <p class="lead mb-5">
                Veuillez choisir le type d'article que vous souhaitez ajouter.
            </p>
            <div class="d-grid gap-3 col-lg-8 mx-auto">
                <a href="{{ route('articles.create') }}" class="btn btn-primary btn-lg py-3">
                    <i class="bi bi-cart-plus me-2"></i> Mettre un article en vente
                </a>
                <a href="{{ route('echanges.create') }}" class="btn btn-warning btn-lg py-3">
                    <i class="bi bi-arrow-left-right me-2"></i> Proposer un troc
                </a>
               <a href="{{ route('donations.create') }}" class="btn btn-danger btn-lg py-3 w-100">
    <i class="bi bi-gift-fill me-2"></i> Faire un don gratuit
</a>
            </div>
        </div>
    </div>
</div>
@endsection