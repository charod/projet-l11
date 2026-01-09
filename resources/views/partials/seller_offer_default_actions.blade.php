<?php use Illuminate\Support\Facades\Storage; ?>
@php
    $proposePhotoUrl = asset('images/default.png');
    $proposeName = 'Article non listé';
    $proposeDescription = $offre->description_propose_hors_bdd ?? '';
    $proposeLink = '#'; // Initialise à '#' par défaut

    if ($offre->echangePropose) {
        // L'offre concerne un article existant dans la BDD
        $proposePhotoUrl = $offre->echangePropose->getMainPhotoUrlAttribute();
        $proposeName = $offre->echangePropose->name;
        $proposeDescription = $offre->echangePropose->description;
        
        // On construit le lien si l'article existe
        // Utilisez le slug si disponible, sinon l'ID
        if ($offre->echangePropose->slug) {
            $proposeLink = route('echanges.show', $offre->echangePropose->slug);
        } else {
            $proposeLink = route('echanges.show', $offre->echangePropose->id);
        }
    } elseif (!empty($offre->photos_propose_hors_bdd) && count($offre->photos_propose_hors_bdd) > 0) {
        // L'offre est un article non listé, mais avec des photos
        $proposePhotoUrl = Storage::url($offre->photos_propose_hors_bdd[0]);
        // $proposeName reste "Article non listé"
        // $proposeLink reste '#' car ce n'est pas un article de la BDD avec une page show
    }
    // Si $offre->echangePropose est null ET pas de photos, $proposePhotoUrl reste 'default.png', $proposeName 'Article non listé', et $proposeLink '#'

    // --- Article Cible ---
    $ciblePhotoUrl = asset('images/default.png');
    $cibleName = 'Article non listé'; // Peut-être toujours l'article de la conversation, donc devrait être initialisé différemment
    $cibleDescription = '';
    $cibleLink = '#'; // Initialise à '#' par défaut

    if ($offre->echangeCible) {
        // L'article cible est un article existant dans la BDD
        $ciblePhotoUrl = $offre->echangeCible->getMainPhotoUrlAttribute();
        $cibleName = $offre->echangeCible->name;
        $cibleDescription = $offre->echangeCible->description;

        // On construit le lien si l'article cible existe
        // Utilisez le slug si disponible, sinon l'ID
        if ($offre->echangeCible->slug) {
            $cibleLink = route('echanges.show', $offre->echangeCible->slug);
        } else {
            $cibleLink = route('echanges.show', $offre->echangeCible->id);
        }
    }
    // Si $offre->echangeCible est null, $ciblePhotoUrl reste 'default.png', $cibleName 'Article non listé', et $cibleLink '#'
@endphp

<div class="d-flex flex-column gap-2">
    {{-- Article Proposé (cliquable) --}}
    {{-- Le lien est généré uniquement si $proposeLink est différent de '#' --}}
    @if($proposeLink !== '#')
        <a href="{{ $proposeLink }}" class="d-flex align-items-center bg-light rounded p-2 border text-decoration-none text-dark">
            <img src="{{ $proposePhotoUrl }}" class="img-thumbnail me-2" style="width: 50px; height: 50px; object-fit: cover;">
            <div class="flex-grow-1">
                <p class="mb-0 small text-muted"> Je vous propose : </p>
                <span class="fw-bold">{{ $proposeName }}</span>
            </div>
        </a>
    @else
        {{-- Si l'article proposé n'est pas cliquable (car non listé), on affiche simplement le div --}}
        <div class="d-flex align-items-center bg-light rounded p-2 border">
            <img src="{{ $proposePhotoUrl }}" class="img-thumbnail me-2" style="width: 50px; height: 50px; object-fit: cover;">
            <div class="flex-grow-1">
                <p class="mb-0 small text-muted"> Je vous propose : </p>
                <span class="fw-bold text-dark">{{ $proposeName }}</span>
            </div>
        </div>
    @endif

    <div class="text-center small text-muted my-1">
        <i class="bi bi-arrow-left-right"></i> Contre
    </div>

    {{-- Article Cible (cliquable) --}}
    {{-- Le lien est généré uniquement si $cibleLink est différent de '#' --}}
    @if($cibleLink !== '#')
        <a href="{{ $cibleLink }}" class="d-flex align-items-center bg-light rounded p-2 border text-decoration-none text-dark">
            <img src="{{ $ciblePhotoUrl }}" class="img-thumbnail me-2" style="width: 50px; height: 50px; object-fit: cover;">
            <div class="flex-grow-1">
                <p class="mb-0 small text-muted"> Votre :</p>
                <span class="fw-bold">{{ $cibleName }}</span>
            </div>
        </a>
    @else
        {{-- Si l'article cible n'est pas cliquable, on affiche simplement le div --}}
        <div class="d-flex align-items-center bg-light rounded p-2 border">
            <img src="{{ $ciblePhotoUrl }}" class="img-thumbnail me-2" style="width: 50px; height: 50px; object-fit: cover;">
            <div class="flex-grow-1">
                <p class="mb-0 small text-muted"> Votre :</p>
                <span class="fw-bold text-dark">{{ $cibleName }}</span>
            </div>
        </div>
    @endif
</div>