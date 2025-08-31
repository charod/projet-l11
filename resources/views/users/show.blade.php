@extends('layouts.app2') {{-- Assurez-vous d'avoir un layout de base --}}

@section('content')
<div class="container py-4"> {{-- Ajout de padding vertical pour l'esthétique --}}
  <h1>
    Profil de l'utilisateur : <span class="text-primary">{{ $user->name }}</span>
    
    @if ($user->is_kyc_verified)
        <span class="badge bg-success" title="Compte vérifié">
            <i class="bi bi-patch-check-fill"></i> Vérifié
        </span>
    @endif

    {{-- Boucle pour afficher les badges de l'utilisateur --}}
    @foreach ($user->badges as $badge)
        @php
            // Associer un style et une icône à chaque type de badge
            $badgeClasses = '';
            $badgeIcon = '';
            
            switch ($badge->slug) {
                case 'nouveau-membre':
                    $badgeClasses = 'bg-info text-dark';
                    $badgeIcon = 'bi bi-person-fill';
                    break;
                case 'ancien':
                    $badgeClasses = 'bg-primary';
                    $badgeIcon = 'bi bi-clock-fill';
                    break;
                case 'vendeur-chevronne':
                    $badgeClasses = 'bg-warning text-dark';
                    $badgeIcon = 'bi bi-award-fill';
                    break;
                case 'bonne-reputation':
                    $badgeClasses = 'bg-success';
                    $badgeIcon = 'bi bi-star-fill';
                    break;
                default:
                    $badgeClasses = 'bg-secondary';
                    $badgeIcon = 'bi bi-dot';
            }
        @endphp

        <span class="badge {{ $badgeClasses }}" title="{{ $badge->description }}">
            <i class="{{ $badgeIcon }}"></i> {{ $badge->name }}
        </span>
    @endforeach
</h1>
    <p class="lead">Email : <strong class="text-muted">{{ $user->email }}</strong></p>
    <hr class="my-4">

    <h2 class="mb-4"><i class="fas fa-comments me-2"></i> Avis reçus</h2>

    @if ($user->avisRecus->isEmpty())
        <div class="alert alert-info text-center py-3" role="alert">
            <i class="fas fa-info-circle me-2"></i> Cet utilisateur n'a pas encore reçu d'avis.
        </div>
    @else
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-primary shadow-sm h-100"> {{-- Ajout d'ombre et hauteur fixe --}}
                    <div class="card-body text-center">
                        <h3 class="card-title text-primary mb-3">
                            <i class="fas fa-star-half-alt"></i> Moyenne des avis
                        </h3>
                        <div class="display-4 fw-bold text-primary mb-2">
                            {{ number_format($user->moyenneAvis(), 1) }}/5
                        </div>
                        <div class="star-rating mb-2" title="{{ number_format($user->moyenneAvis(), 1) }} sur 5">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($user->moyenneAvis()))
                                    <i class="fas fa-star text-warning"></i>
                                @elseif($i - 0.5 <= $user->moyenneAvis())
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                @else
                                    <i class="far fa-star text-warning"></i>
                                @endif
                            @endfor
                        </div>
                        <p class="text-muted mb-0">
                            Basé sur {{ $user->avisRecus->count() }} avis
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-success shadow-sm h-100"> {{-- Ajout d'ombre et hauteur fixe --}}
                    <div class="card-body">
                        <h3 class="card-title text-success mb-3">
                            <i class="fas fa-clock-rotate-left"></i> Dernier avis
                        </h3>
                        @php $lastReview = $user->avisRecus->last(); @endphp
                        @if($lastReview) {{-- Vérifier si un dernier avis existe --}}
                            <div class="d-flex align-items-center mb-2">
                                <div class="rating-display me-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $lastReview->note)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                                <strong>{{ $lastReview->note }}/5</strong>
                            </div>
                            @if($lastReview->commentaire)
                                <blockquote class="blockquote mb-2">
                                    <p class="mb-0">"{{ $lastReview->commentaire }}"</p>
                                </blockquote>
                            @endif
                            <p class="text-muted mb-0">
                                <small>
                                    Par
                                    @if ($lastReview->author)
                                        <a href="{{ route('users.show', $lastReview->author->id) }}" class="text-decoration-none text-info">
                                            {{ $lastReview->author->name }}
                                        </a>
                                    @else
                                        <span>Utilisateur inconnu</span>
                                    @endif
                                    le {{ $lastReview->created_at->isoFormat('LL') }}
                                </small>
                            </p>
                        @else
                            <p class="text-muted">Aucun avis récent à afficher.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @if($user->avisRecus->count() > 1)
            <div class="text-center mt-4">
                <a href="{{ route('profile.avis.all', $user->id) }}" class="btn btn-outline-primary">
                    <i class="fas fa-list me-2"></i> Voir tous les avis ({{ $user->avisRecus->count() }})
                </a>
            </div>
        @endif
    @endif

    <hr class="my-4">

    @auth
    @if(Auth::id() === $user->id)
      <div class="d-flex flex-wrap gap-2 mb-4">
    {{-- Menu Déroulant "Mon Profil" --}}
  <div class="dropdown">
    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-circle me-2"></i> Mon Profil
    </button>
    <ul class="dropdown-menu">
        <li>
            <a class="dropdown-item" href="{{ route('users.edit', $user->id) }}">
                <i class="bi bi-pencil-square me-2"></i> Modifier mon profil
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ route('profile', ['id' => Auth::id()]) }}">
                <i class="bi bi-credit-card me-2"></i> Informations bancaires
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ route('profile.security') }}">
                <i class="bi bi-shield-lock me-2"></i> Sécurité (2FA)
            </a>
        </li>
        
        {{-- Ajout d'un séparateur visuel --}}
        <li><hr class="dropdown-divider"></li>

        {{-- Logique de vérification d'identité (KYC) --}}
        <li>
            @if ($user->kycVerification)
                @if ($user->kycVerification->status === 'verified')
                    <span class="dropdown-item-text text-success">
                        <i class="bi bi-patch-check-fill me-2"></i> Vérification d'identité
                    </span>
                @elseif ($user->kycVerification->status === 'pending' || $user->kycVerification->status === 'in_review')
                    <a class="dropdown-item text-warning" href="{{ route('kyc.show') }}">
                        <i class="bi bi-clock me-2"></i> Vérification en attente
                    </a>
                @elseif ($user->kycVerification->status === 'rejected')
                    <a class="dropdown-item text-danger" href="{{ route('kyc.show') }}">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Vérification rejetée
                    </a>
                @endif
            @else
                {{-- L'utilisateur n'a pas encore soumis de documents --}}
                <a class="dropdown-item text-primary" href="{{ route('kyc.show') }}">
                    <i class="bi bi-person-badge-fill me-2"></i> Vérifier mon identité
                </a>
            @endif
        </li>
    </ul>
</div>

    {{-- Autres boutons, séparés du menu de profil --}}
    {{-- DÉBUT du NOUVEAU BOUTON pour les litiges --}}
    @if ($openDisputesCount > 0)
        <a href="{{ route('disputes.index') }}" class="btn btn-warning position-relative">
            <i class="bi bi-gavel me-2"></i> Voir mes litiges
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $openDisputesCount }}
                <span class="visually-hidden">litiges en cours</span>
            </span>
        </a>
    @endif
    {{-- FIN du NOUVEAU BOUTON pour les litiges --}}
    
    {{-- Condition pour afficher le bouton premium --}}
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
                <i class="fas fa-star me-1"></i> Activer Premium (30 jours)
            </button>
        </form>
    @else
        <button class="btn btn-sm btn-success" disabled>
            <i class="fas fa-star me-1"></i> Premium actif jusqu'au {{ $premium->featured_until->format('d/m/Y') }}
        </button>
    @endif
</div>
    @endif
@endauth

    <h2 class="mb-4"><i class="fas fa-box-open me-2"></i> Articles publiés</h2>

    @if ($user->articles->isEmpty())
        <div class="alert alert-info text-center py-3" role="alert">
            <i class="fas fa-info-circle me-2"></i> Cet utilisateur n'a pas encore publié d'articles.
        </div>
    @else
        {{-- Changement de la grille pour afficher les articles en une seule colonne sur tous les écrans --}}
        <div class="row row-cols-1 g-5">
            @foreach ($user->articles as $article)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="row g-0"> {{-- Utilise une grille interne pour l'image et le contenu côte à côte --}}
                            <div class="col-md-4"> {{-- Colonne pour l'image (prend 4/12 de la largeur sur les écrans moyens et plus) --}}
                                <a href="{{ route('articles.show', $article->id) }}" class="d-block h-100"> {{-- Lien sur l'image --}}
                                    @if ($article->photos->isNotEmpty() && $article->photos->first()->url)
                                        <img src="{{ $article->photos->first()->url }}" class="img-fluid rounded-start" alt="Image de {{ $article->name }}" style="height: 210%; object-fit: cover; min-height: 40px;">
                                    @else
                                        <img src="{{ $article->main_photo }}" class="img-fluid rounded-start" alt="{{ $article->name }}" style="height: 210%; object-fit: cover; min-height: 180px;">
                                    @endif
                                </a>
                            </div>
                            <div class="col-md-8 position-relative"> {{-- Colonne pour le contenu (prend 8/12 de la largeur) --}}
                                     {{-- DÉBUT DU CODE POUR LE BOUTON AVEC TROIS POINTS --}}
                                    @auth
                                        @if (Auth::id() === $article->user_id)
                                        <div class="position-relative top-12 end-0 p-1">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light rounded-circle shadow" type="button" id="dropdownMenuButton{{ $article->id }}" data-bs-toggle="dropdown" aria-expanded="false" title="Options de l'article">
                                                    <i class="bi bi-three-dots-vertical"></i> </button>
                                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $article->id }}">
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('articles.edit', $article->id) }}">
                                                            <i class="bi bi-pencil me-2"></i> Modifier
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <button type="button" class="dropdown-item text-danger d-flex align-items-center"
                                                                data-bs-toggle="modal" data-bs-target="#deleteArticleModal"
                                                                data-article-id="{{ $article->id }}"
                                                                data-article-name="{{ $article->name }}">
                                                            <i class="bi bi-trash me-2"></i> Supprimer
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        @endif
                                    @endauth
                                    {{-- FIN DU CODE --}}
                                    
   <div class="mt-3 d-flex gap-2">
    {{-- "Rendre urgent" uniquement pour le propriétaire --}}
    @if (Auth::id() === $article->user_id)
        @if (!$article->is_urgent || ($article->urgent_until && $article->urgent_until->isPast()))
            <form action="{{ route('premium.checkout') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="article">
                <input type="hidden" name="option" value="urgent">
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i> Rendre urgent (30 jours)
                </button>
            </form>
        @else
            {{-- statut d'urgence pour le propriétaire --}}
            <button class="btn btn-sm btn-danger" disabled>
                <i class="fas fa-exclamation-triangle me-1"></i> En Vente Urgente (actif) jusqu'au {{ $article->urgent_until->format('d/m/Y') }}
            </button>
        @endif
    @else
        {{-- Pour les visiteurs urgent --}}
        @if ($article->is_urgent && $article->urgent_until && $article->urgent_until->isFuture())
            <button class="btn btn-sm btn-danger" disabled>
                <i class="fas fa-exclamation-triangle me-1"></i> Urgent
            </button>
        @endif
    @endif
</div>
                                <div class="card-body d-flex flex-column h-100">
                                    <h5 class="card-title text-truncate mb-2">{{ $article->name }}</h5>
                                   
 <strong class="text-primary fs-5">{{ number_format($article->price, 2) }} €</strong>
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                        <p class="card-text text-muted flex-grow-1 mb-3">{{ Str::limit($article->description, 100) }}</p>
                                       
                                        <small class="text-muted text-end">
                                            @if($article->city)
                                                <i class="bi bi-geo-alt"></i> {{ $article->city->name }}
                                                @if(isset($article->distance))
                                                    ({{ number_format($article->distance, 1) }} km)
                                                @endif
                                            @else
                                                <i class="bi bi-geo-alt"></i> Ville inconnue
                                            @endif
                                        </small>
                                    </div>
                                    {{-- Le bouton "Voir l'article" a été supprimé d'ici --}}


                                </div> {{-- Fin card-body --}}
                            </div> {{-- Fin col-md-8 --}}
                        </div> {{-- Fin row g-0 --}}
                    </div> {{-- Fin card --}}
                </div> {{-- Fin col --}}
            @endforeach
        </div>
    @endif
</div>

{{-- MODALE DE CONFIRMATION DE SUPPRESSION DE L'ARTICLE --}}
<div class="modal fade" id="deleteArticleModal" tabindex="-1" aria-labelledby="deleteArticleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteArticleModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmation de Suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="lead mb-3">Êtes-vous sûr de vouloir **SUPPRIMER DÉFINITIVEMENT** l'article :</p>
                <h4 class="text-danger fw-bold" id="articleNamePlaceholder"></h4>
                <p class="text-muted mt-3"><i class="bi bi-info-circle-fill me-1"></i> Cette action est irréversible et supprimera également les messages et signalements liés à cet article.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="confirmDeleteForm" method="POST" action=""> {{-- L'action est définie par JS --}}
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .rating-display {
        font-size: 1.2rem;
        line-height: 1;
    }
    .star-rating {
        font-size: 1.5rem;
    }
    .card {
        border-radius: 0.5rem;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
    }
    /* Styles pour l'image dans la nouvelle disposition horizontale */
    .card .row.g-0 .col-md-4 img {
        border-top-left-radius: 0.5rem; /* Coins arrondis en haut et en bas à gauche */
        border-bottom-left-radius: 0.5rem;
        border-top-right-radius: 0; /* Pas de coins arrondis à droite */
        border-bottom-right-radius: 0;
    }

    /* Si pas d'image, s'assurer que le fond gris a aussi les bons coins */
    .card .row.g-0 .col-md-4 .bg-light { /* Ajouté pour le cas sans image */
        border-top-left-radius: 0.5rem;
        border-bottom-left-radius: 0.5rem;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .object-fit-cover {
        object-fit: cover;
    }
    /* Styles pour le bouton des trois points */
    .dropdown-toggle::after {
        display: none; /* Cache la flèche par défaut du dropdown de Bootstrap */
    }
    .btn.rounded-circle {
        width: 38px; /* Ajuster pour un bouton rond */
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        background-color: rgba(255, 255, 255, 0.8); /* Fond semi-transparent */
        border: none;
    }
    .btn.rounded-circle:hover {
        background-color: rgba(255, 255, 255, 1); /* Plus opaque au survol */
    }
    .btn.rounded-circle i {
        color: #343a40; /* Couleur de l'icône */
    }
    .btn-close-white {
        filter: invert(1) grayscale(100%) brightness(200%); /* Rend le bouton blanc */
    }
    .modal-header.bg-danger {
        background-color: #dc3545 !important; /* Couleur rouge de Bootstrap */
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var deleteArticleModal = document.getElementById('deleteArticleModal');
        if (deleteArticleModal) {
            deleteArticleModal.addEventListener('show.bs.modal', function (event) {
                // Bouton qui a déclenché la modale
                var button = event.relatedTarget;

                // Récupérer les données des attributs data-*
                var articleId = button.getAttribute('data-article-id');
                var articleName = button.getAttribute('data-article-name');

                // Mettre à jour le texte de la modale avec le nom de l'article
                var articleNamePlaceholder = deleteArticleModal.querySelector('#articleNamePlaceholder');
                if (articleNamePlaceholder) {
                    articleNamePlaceholder.textContent = articleName;
                }

                // Mettre à jour l'action du formulaire
                var confirmDeleteForm = deleteArticleModal.querySelector('#confirmDeleteForm');
                if (confirmDeleteForm) {
                    // Assurez-vous que cette route correspond bien à celle de votre fichier web.php
                    // Exemple: route('articles.destroy', $article->id) doit être /articles/{id} avec méthode DELETE
                    confirmDeleteForm.action = `/articles/${articleId}`;
                }
            });
        }
    });
</script>
@endsection