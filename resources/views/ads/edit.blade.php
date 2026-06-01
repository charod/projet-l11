@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Modifier ma publicité</h5>
                </div>
                <div class="card-body p-4">
                    
                    {{-- ZONE DE PREVIEW EN TEMPS RÉEL --}}
                    <p class="small text-muted mb-2">Aperçu de votre modification :</p>
                    <div id="ad-preview" class="rounded-4 mb-4 overflow-hidden shadow-sm" style="height: 60px; background: {{ $ad->bg_color }};">
                        <div class="d-flex align-items-center h-100 px-3">
                            <span id="preview-type" class="badge bg-white text-dark me-2">{{ $ad->type }}</span>
                            <p id="preview-title" class="mb-0 text-white fw-bold text-truncate me-auto">{{ $ad->title }}</p>
                            <button class="btn btn-sm btn-light rounded-pill disabled" style="font-size: 0.7rem;">Détails</button>
                        </div>
                    </div>

                    <form action="{{ route('ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            {{-- Titre --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Titre de l'annonce</label>
                                <input type="text" name="title" id="input-title" class="form-control" value="{{ $ad->title }}" maxlength="55" required>
                            </div>

                            {{-- Type et Couleur --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Type de badge</label>
                                <select name="type" id="input-type" class="form-select">
                                    <option value="SPONSO" {{ $ad->type == 'SPONSO' ? 'selected' : '' }}>SPONSO</option>
                                    <option value="PROMO" {{ $ad->type == 'PROMO' ? 'selected' : '' }}>PROMO</option>
                                    <option value="OFFRE" {{ $ad->type == 'OFFRE' ? 'selected' : '' }}>OFFRE</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Couleur de fond</label>
                                <input type="color" name="bg_color" id="input-bg" class="form-control form-control-color w-100" value="{{ $ad->bg_color }}">
                            </div>

                            {{-- Image --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Image publicitaire (Laissez vide pour conserver l'actuelle)</label>
                                <div class="d-flex align-items-center bg-light p-2 rounded border">
                                    <img src="{{ asset('storage/' . $ad->image_path) }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <input type="file" name="image_path" class="form-control">
                                </div>
                                <small class="text-muted">Format 1:1 (carré) recommandé, Max 2Mo.</small>
                            </div>

                            {{-- Lien --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Lien de destination (URL)</label>
                                <input type="url" name="link" class="form-control" value="{{ $ad->link }}" placeholder="https://votre-site.com">
                            </div>
                        </div>

                        <div class="mt-4 d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold">Enregistrer les modifications</button>
                            <a href="{{ route('ads.index') }}" class="btn btn-link text-muted">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT POUR L'APERÇU DYNAMIQUE --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputTitle = document.getElementById('input-title');
        const inputType = document.getElementById('input-type');
        const inputBg = document.getElementById('input-bg');
        
        const previewTitle = document.getElementById('preview-title');
        const previewType = document.getElementById('preview-type');
        const adPreview = document.getElementById('ad-preview');

        inputTitle.addEventListener('input', (e) => previewTitle.textContent = e.target.value);
        inputType.addEventListener('change', (e) => previewType.textContent = e.target.value);
        inputBg.addEventListener('input', (e) => adPreview.style.background = e.target.value);
    });
</script>
@endsection