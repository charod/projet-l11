@extends('layouts.app2')

@section('styles')
<style>
    /* Styles généraux pour leboncoin-like */
    body {
        background-color: #f2f4f5; /* Fond clair */
    }

    .container {
        max-width: 1200px; /* Augmenter la largeur maximale pour 7 colonnes */
    }

    /* En-tête du profil */
    .profile-header {
        background-color: #ffffff;
        padding: 2rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .profile-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
    }

    .profile-header .lead {
        font-size: 1rem;
        color: #666;
    }

    .leboncoin-tabs .nav-link {
        color: #666;
        font-weight: 600;
        border: none;
        border-bottom: 3px solid transparent; /* Bordure transparente pour le non-actif */
        padding: 1rem 0.5rem;
        transition: all 0.3s ease;
    }

    .leboncoin-tabs .nav-link.active {
        color: #007bff; /* Couleur primaire pour l'actif */
        border-bottom-color: #007bff; /* Bordure bleue pour l'actif */
        background-color: transparent;
    }

    .leboncoin-tabs .nav-link:hover:not(.active) {
        color: #0056b3;
        border-bottom-color: #a7d9ff; /* Légère couleur au survol */
    }

    /* Boutons d'action */
    .profile-actions .btn {
        font-size: 0.9rem;
        padding: 0.6rem 1rem;
        border-radius: 8px;
    }

    /* Cartes d'articles (annonces) */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden; /* Assure que les coins arrondis fonctionnent avec l'image */
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        display: flex; /* Utiliser flexbox pour la carte */
        flex-direction: column; /* Organiser le contenu en colonne */
        height: 100%; /* S'assurer que les cartes ont la même hauteur */
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .leboncoin-card-link {
        text-decoration: none;
        color: inherit;
        display: flex; /* Utiliser flexbox pour le lien */
        flex-direction: column; /* Pour que le contenu à l'intérieur du lien soit en colonne */
        flex-grow: 1; /* Permet au lien de prendre tout l'espace disponible */
    }
.article-card {
    height: 260px;
    transition: transform 0.2s ease-in-out;
    overflow: hidden;
}
.article-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.article-card:hover .article-img {
    transform: scale(1.05);
}
.article-card .dropdown .btn {
    background-color: rgba(255,255,255,0.9);
    border: none;
}

.article-card .dropdown .btn:hover {
    background-color: rgba(255,255,255,1);
}
    .article-img {
        height: 150px; /* Augmenter la taille de l'image pour un affichage vertical */
        width: 100%;
        object-fit: cover;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px; /* Coins arrondis en haut pour carte verticale */
        border-bottom-left-radius: 0; /* Supprimer l'arrondi en bas à gauche */
    }

    .card-body {
        padding: 1rem;
        flex-grow: 1; /* Permet au corps de prendre de l'espace */
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Pour pousser la ville/date en bas */
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .card-text {
        font-size: 0.85rem;
        color: #666;
        line-height: 1.4;
        margin-bottom: 0.5rem; /* Ajuster la marge */
    }

    .card-options {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
    }
    .card-options .btn {
        background-color: rgba(255, 255, 255, 0.9);
        border: none;
        color: #555;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .card-options .btn:hover {
        background-color: rgba(255, 255, 255, 1);
        color: #333;
    }

    /* Avis */
    .star-rating {
        font-size: 1.6rem; /* Taille des étoiles */
    }

    .star-rating .fa-star, .star-rating .fa-star-half-alt {
        color: #ffc107; /* Couleur jaune Bootstrap */
    }

    /* Modale de suppression */
    .modal-header.bg-danger {
        background-color: #dc3545 !important;
    }
    .btn-close-white {
        filter: brightness(0) invert(1); /* Rend l'icône de fermeture blanche */
    }

    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        .profile-header {
            padding: 1.5rem 1rem;
        }
        .profile-header h1 {
            font-size: 1.5rem;
        }
        .leboncoin-tabs .nav-link {
            font-size: 0.9rem;
            padding: 0.8rem 0.5rem;
        }
        /* Enlever l'ancienne image-size car on passe en vertical */
        /* .article-img { height: 100px; } */ 
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="profile-header text-center mb-4">
        {{-- En-tête du profil --}}
        <h1>
            <span class="text-primary">{{ $user->name }}</span>
            @if ($user->is_kyc_verified)
                <span class="badge bg-success ms-2" title="Compte vérifié">
                    <i class="bi bi-patch-check-fill"></i> Vérifié
                </span>
            @endif
        </h1>
        <p class="lead">{{ $user->email }}</p>
{{-- NOUVEAU : Statut de Connectivité et Réactivité --}}
    <div class="mb-3">
        <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill bg-light border">
            {{-- Connectivité --}}
            <span class="me-3">
                <i class="bi bi-circle-fill {{ $user->is_online ? 'text-success' : 'text-secondary' }}" style="font-size: 0.7rem;"></i>
                <small class="fw-bold">
                    {{ $user->is_online ? 'En ligne' : 'Vu ' . ($user->last_seen ? $user->last_seen->diffForHumans() : 'il y a longtemps') }}
                </small>
            </span>

            {{-- Réactivité --}}
            @if($user->average_response_time)
                <span class="text-muted border-start ps-3">
                    <i class="bi bi-lightning-charge-fill text-warning"></i>
                    <small>{{ $user->average_response_time }}</small>
                </span>
            @endif
        </div>
    </div>
        {{-- Affichage des Badges --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
            @foreach ($user->badges as $badge)
                @php
                    $badgeClasses = '';
                    $badgeIcon = '';
                    switch ($badge->slug) {
                        case 'nouveau-membre': $badgeClasses = 'bg-info text-dark'; $badgeIcon = 'bi bi-person-fill'; break;
                        case 'ancien': $badgeClasses = 'bg-primary'; $badgeIcon = 'bi bi-clock-fill'; break;
                        case 'vendeur-chevronne': $badgeClasses = 'bg-warning text-dark'; $badgeIcon = 'bi bi-award-fill'; break;
                        case 'bonne-reputation': $badgeClasses = 'bg-success'; $badgeIcon = 'bi bi-star-fill'; break;
                        default: $badgeClasses = 'bg-secondary'; $badgeIcon = 'bi bi-dot';
                    }
                @endphp
                <span class="badge {{ $badgeClasses }}" title="{{ $badge->description }}">
                    <i class="{{ $badgeIcon }} me-1"></i> {{ $badge->name }}
                </span>
            @endforeach
        </div>
    </div>

    {{-- Tabs de Navigation --}}
    <ul class="nav nav-tabs nav-justified okazcoin-tabs mb-4" id="profileTab" role="tablist">
        <li class="nav-item" role="presentation">
            {{-- Compte le total des annonces fusionnées --}}
            <a class="nav-link active" id="articles-tab" data-bs-toggle="tab" href="#articles-content" role="tab" aria-controls="articles-content" aria-selected="true">
                <i class="fas fa-box-open me-1"></i> Annonces ({{ $advertisements->count() }})
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="reviews-tab" data-bs-toggle="tab" href="#reviews-content" role="tab" aria-controls="reviews-content" aria-selected="false">
                <i class="fas fa-comments me-1"></i> Avis ({{ $user->avisRecus->count() }})
            </a>
        </li>
    </ul>

    <div class="tab-content">
        {{-- ONGLE T 1 : ANNONCES FUSIONNÉES --}}
        <div class="tab-pane fade show active" id="articles-content" role="tabpanel" aria-labelledby="articles-tab">

            @auth
            @if(Auth::id() === $user->id)
                {{-- Bloc d'actions du propriétaire du profil (inchangé) --}}
                <div class="d-flex flex-wrap gap-2 mb-4 profile-actions">
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="profileDropdownButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i> Mon Profil
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="profileDropdownButton">
                            <li><a class="dropdown-item" href="{{ route('users.edit', $user->id) }}"><i class="bi bi-pencil-square me-2"></i> Modifier mon profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile', ['id' => Auth::id()]) }}"><i class="bi bi-credit-card me-2"></i> Informations bancaires</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.security') }}"><i class="bi bi-shield-lock me-2"></i> Sécurité (2FA)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                @if ($user->kycVerification)
                                    @if ($user->kycVerification->status === 'verified')
                                        <span class="dropdown-item-text text-success"><i class="bi bi-patch-check-fill me-2"></i> Vérification d'identité</span>
                                    @elseif ($user->kycVerification->status === 'pending' || $user->kycVerification->status === 'in_review')
                                        <a class="dropdown-item text-warning" href="{{ route('kyc.show') }}"><i class="bi bi-clock me-2"></i> Vérification en attente</a>
                                    @elseif ($user->kycVerification->status === 'rejected')
                                        <a class="dropdown-item text-danger" href="{{ route('kyc.show') }}"><i class="bi bi-exclamation-triangle-fill me-2"></i> Vérification rejetée</a>
                                    @endif
                                @else
                                    <a class="dropdown-item text-primary" href="{{ route('kyc.show') }}"><i class="bi bi-person-badge-fill me-2"></i> Vérifier mon identité</a>
                                @endif
                            </li>
                        </ul>
                    </div>

                    @if ($openDisputesCount > 0)
                        <a href="{{ route('disputes.index') }}" class="btn btn-warning position-relative">
                            <i class="bi bi-gavel me-2"></i> Mes litiges
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $openDisputesCount }}
                                <span class="visually-hidden">litiges en cours</span>
                            </span>
                        </a>
                    @endif

                    @php
                        $premium = $user->userPremium;
                        $isPremiumActive = $premium && $premium->is_featured && $premium->featured_until && $premium->featured_until->isFuture();
                    @endphp
                    @if(!$isPremiumActive)
                        <form action="{{ route('premium.checkout') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="user">
                            <input type="hidden" name="option" value="featured">
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-star me-1"></i> Activer Premium
                            </button>
                        </form>
                    @else
                        <button class="btn btn-sm btn-success" disabled>
                            <i class="fas fa-star me-1"></i> Premium actif
                        </button>
                    @endif
                </div>
            @endif
            @endauth

            {{-- LOGIQUE D'AFFICHAGE DES ANNONCES (Articles, Échanges, Donations) --}}
@if ($advertisements->isEmpty())
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 py-5 text-center bg-white">
            <div class="card-body">
                {{-- Illustration ou Icône --}}
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-box-seam text-muted" style="font-size: 2rem;"></i>
                    </div>
                </div>
                
                {{-- Texte --}}
                <h5 class="fw-bold text-dark">Aucune annonce pour le moment</h5>
                <p class="text-muted mx-auto" style="max-width: 300px; font-size: 0.9rem;">
                    Cet utilisateur n'a pas encore publié d'articles, d'échanges ou de donations sur la plateforme.
                </p>

                {{-- Bouton optionnel (si c'est le profil de l'utilisateur connecté) --}}
                @if(auth()->check() && auth()->id() === $user->id)
                    <a href="{{ route('articles.create') }}" class="btn btn-primary btn-sm px-4 rounded-pill mt-2">
                        Publier ma première annonce
                    </a>
                @endif
            </div>
        </div>
    </div>
@else
    {{-- Ici ta boucle foreach avec tes nouvelles cards premium --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
        @foreach($advertisements as $item)
            <div class="col">
                {{-- Intègre ici le code de la Card Premium (Vinted style) que nous avons fait juste avant --}}
                @include('partials.ad-card', ['item' => $item])
                
            </div>
        @endforeach
    </div>
@endif
        </div>

        {{-- ONGLE T 2 : AVIS (INCHANGÉ) --}}
        <div class="tab-pane fade" id="reviews-content" role="tabpanel" aria-labelledby="reviews-tab">
            @if ($user->avisRecus->isEmpty())
                <div class="alert alert-info text-center py-5" role="alert">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <p class="mb-0">Cet utilisateur n'a pas encore reçu d'avis.</p>
                </div>
            @else
                {{-- ... (Code de la moyenne des avis et des derniers avis INCHANGÉ) ... --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <h3 class="card-title text-primary mb-3">Moyenne des avis</h3>
                        <div class="display-4 fw-bold text-primary mb-2">
                            {{ number_format($user->moyenneAvis(), 1) }}/5
                        </div>
                        <div class="star-rating mb-3" title="{{ number_format($user->moyenneAvis(), 1) }} sur 5">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($user->moyenneAvis()))
                                    <i class="fas fa-star"></i>
                                @elseif($i - 0.5 <= $user->moyenneAvis())
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <p class="text-muted mb-0">
                            Basé sur {{ $user->avisRecus->count() }} avis
                        </p>
                    </div>
                </div>

                @if($user->avisRecus->count() > 1)
                    <div class="text-center mb-4">
                        <a href="{{ route('profile.avis.all', $user->id) }}" class="btn btn-outline-primary w-100 py-2">
                            <i class="fas fa-list me-2"></i> Voir tous les avis ({{ $user->avisRecus->count() }})
                        </a>
                    </div>
                @endif
                
                <h4 class="mb-3">Derniers avis reçus</h4>
                <div class="row row-cols-1 g-3">
                @foreach ($user->avisRecus->sortByDesc('created_at')->take(5) as $review) 
                    <div class="col">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="star-rating me-2 small">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->note)
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <strong>{{ $review->note }}/5</strong>
                                </div>
                                @if($review->comment)
                                    <p class="mb-2 text-muted fst-italic">"{{ $review->comment }}"</p>
                                @endif
                                <p class="text-muted mb-0 mt-2">
                                    <small>
                                        Par
                                        @if ($review->author)
                                            <a href="{{ route('users.show', $review->author->id) }}" class="text-decoration-none text-info">
                                                {{ $review->author->name }}
                                            </a>
                                        @else
                                            <span>Utilisateur inconnu</span>
                                        @endif
                                        le {{ $review->created_at->isoFormat('LL') }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- MODALE DE CONFIRMATION DE SUPPRESSION DE L'ARTICLE (maintenant générique) --}}
<div class="modal fade" id="deleteArticleModal" tabindex="-1" aria-labelledby="deleteArticleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteArticleModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmation de Suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="lead mb-3">Êtes-vous sûr de vouloir **SUPPRIMER DÉFINITIVEMENT** l'annonce de type <strong id="adTypePlaceholder" class="text-danger"></strong> :</p>
                <h4 class="text-danger fw-bold" id="articleNamePlaceholder"></h4>
                <p class="text-muted mt-3"><i class="bi bi-info-circle-fill me-1"></i> Cette action est irréversible et supprimera également les données associées à cette annonce.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="confirmDeleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- N'oubliez pas d'inclure bootstrap.bundle.min.js ici ou dans votre layout.app2 --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var deleteArticleModal = document.getElementById('deleteArticleModal');
        if (deleteArticleModal) {
            deleteArticleModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var articleId = button.getAttribute('data-article-id');
                var articleName = button.getAttribute('data-article-name');
                var articleNamePlaceholder = deleteArticleModal.querySelector('#articleNamePlaceholder');
                if (articleNamePlaceholder) {
                    articleNamePlaceholder.textContent = articleName;
                }
                var confirmDeleteForm = deleteArticleModal.querySelector('#confirmDeleteForm');
                if (confirmDeleteForm) {
                    confirmDeleteForm.action = `/articles/${articleId}`;
                }
            });
        }
    });
    document.addEventListener('DOMContentLoaded', function() {
        var deleteAdModal = document.getElementById('deleteArticleModal');
        var articleNamePlaceholder = document.getElementById('articleNamePlaceholder');
        var adTypePlaceholder = document.getElementById('adTypePlaceholder');
        var confirmDeleteForm = document.getElementById('confirmDeleteForm');

        deleteAdModal.addEventListener('show.bs.modal', function (event) {
            // Bouton qui a déclenché le modal
            var button = event.relatedTarget;
            
            // Récupérer les données passées via data-*
            var adId = button.getAttribute('data-ad-id');
            var adName = button.getAttribute('data-ad-name');
            var adType = button.getAttribute('data-ad-type');
            var adRoutePrefix = button.getAttribute('data-ad-route-prefix'); // ex: articles, echanges, donations

            // Mettre à jour les placeholders dans la modale
            articleNamePlaceholder.textContent = adName;
            adTypePlaceholder.textContent = adType;

            // Mettre à jour l'action du formulaire de suppression
            // On construit l'URL pour pointer vers la route de suppression correcte (ex: /articles/123)
            // L'utilisation de `url('/')` est sécurisée.
            confirmDeleteForm.action = '{{ url('/') }}/' + adRoutePrefix + '/' + adId;
        });
    });
</script>
@endsection