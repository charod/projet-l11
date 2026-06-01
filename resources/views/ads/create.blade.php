@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-4 text-primary"><i class="bi bi-megaphone me-2"></i>Créer ma publicité</h2>
                    
                    <form action="{{ route('ads.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Accroche publicitaire</label>
                            <input type="text" name="title" class="form-control rounded-pill" placeholder="Ex: -20% sur tous les articles de sport" maxlength="80" required>
                            <div class="form-text">Maximum 80 caractères pour rester lisible sur la bande.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Lien de redirection</label>
                                <input type="url" name="link" class="form-control rounded-pill" placeholder="https://votre-site.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Type d'étiquette</label>
                                <select name="type" class="form-select rounded-pill">
                                    <option value="SPONSO">Sponsorisé</option>
                                    <option value="OFFRE">Offre spéciale</option>
                                    <option value="PROMO">Promotion</option>
                                </select>
                            </div>
                        </div>

                        <div class="row align-items-end">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Image / Icône</label>
                                <input type="file" name="image_path" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Couleur de fond</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="color" name="bg_color" class="form-control form-control-color border-0" value="#d74e33" style="width: 60px;">
                                    <span class="text-muted small">Cliquez pour choisir</span>
                                </div>
                            </div>
                        </div>
<h4 class="fw-bold mb-3 mt-4">Choisissez votre formule</h4>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <input type="radio" class="btn-check" name="plan" id="plan_monthly" value="monthly" checked autocomplete="off">
        <label class="btn btn-outline-primary w-100 p-3 rounded-4 shadow-sm h-100" for="plan_monthly">
            <div class="fw-bold fs-5">Abonnement Mensuel</div>
            <div class="display-6 my-2">9.99€<span class="fs-6 text-muted">/mois</span></div>
            <ul class="list-unstyled small mb-0">
                <li><i class="bi bi-check2-circle me-1"></i>Visibilité 24h/24</li>
                <li><i class="bi bi-check2-circle me-1"></i>Modifiable à tout moment et sans engagement</li>
            </ul>
        </label>
    </div>
    <div class="col-md-6">
        <input type="radio" class="btn-check" name="plan" id="plan_yearly" value="yearly" autocomplete="off">
        <label class="btn btn-outline-primary w-100 p-3 rounded-4 shadow-sm h-100" for="plan_yearly">
            <div class="fw-bold fs-5">Abonnement Annuel</div>
            <div class="display-6 my-2">99.00€<span class="fs-6 text-muted">/an</span></div>
            <div class="badge bg-success mb-2">2 MOIS OFFERTS</div>
            <ul class="list-unstyled small mb-0">
                <li><i class="bi bi-check2-circle me-1"></i>Économie de 20€</li>
                <li><i class="bi bi-check2-circle me-1"></i>Support prioritaire</li>
            </ul>
        </label>
    </div>
</div>
                        <hr class="my-4 opacity-50">

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                                Publier ma publicité
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection