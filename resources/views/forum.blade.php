@extends('layouts.app2')
@section('meta_title', "Accueil - L'OkazDuCoin")
@section('meta_description', "Découvrez des annonces de vente, dons et échanges sur L'OkazDuCoin.")
@section('meta_image', url('assets/images/1.png'))
@section('meta_url', route('articles.index'))
@section('content')
<div class="container py-5 text-center">
    <div class="py-5">
        <i class="bi bi-chat-heart text-primary display-1 mb-4"></i>
        <h1 class="fw-bold">La communauté OkazDuCoin</h1>
        <p class="lead text-muted mx-auto" style="max-width: 600px;">
            Le forum est l'endroit idéal pour partager vos meilleures trouvailles, demander des conseils de vente ou discuter d'économie circulaire.
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="p-4 border rounded-4">
                <h5 class="fw-bold">Conseils & Astuces</h5>
                <p class="small text-muted">Comment faire de belles photos ? Comment fixer le bon prix ?</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border rounded-4">
                <h5 class="fw-bold">Entraide</h5>
                <p class="small text-muted">Une question sur un envoi ou un échange ? La communauté vous répond.</p>
            </div>
        </div>
    </div>

    <div class="mt-5 p-5 bg-light rounded-4">
        <h4 class="fw-bold mb-3">Le forum arrive très bientôt !</h4>
        <p class="text-muted mb-4">En attendant, rejoignez-nous sur nos réseaux sociaux pour échanger avec les autres membres.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="https://www.facebook.com/profile.php?id=61583318524102" class="btn btn-dark rounded-pill px-4"><i class="bi bi-facebook me-2"></i>Facebook</a>
            <a href="#" class="btn btn-dark rounded-pill px-4"><i class="bi bi-instagram me-2"></i>Instagram</a>
        </div>
    </div>
</div>
@endsection