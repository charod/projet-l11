@extends('layouts.app2')

@section('content')
<div class="container py-4 py-md-5">

 {{-- En-tête de la section principale --}}
<div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4 pb-3 border-bottom">
    <div class="d-flex align-items-center">
        {{-- Avatar Dynamique --}}
        <div class="me-4 position-relative">
            <img class="rounded-circle border border-3 border-white shadow-sm" 
                 src="{{ auth()->user()->avatar ? asset('storage/avatars/'.auth()->user()->avatar) : asset('img/undraw_profile.svg') }}" 
                 alt="Photo de profil" 
                 style="width: 80px; height: 80px; object-fit: cover;">
            
            {{-- Petit badge de statut (optionnel) --}}
            <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-2 border-white rounded-circle"></span>
        </div>

        <div>
            <h2 class="mb-0 text-dark display-6 fw-bold">
                Mon Espace Personnel
            </h2>
            <p class="text-muted mb-0">Bienvenue, {{ auth()->user()->name }}</p>
        </div>
    </div>

    {{-- Bouton d'action rapide (optionnel) --}}
    <div class="mt-3 mt-md-0">
        <a href="{{ route('users.edit', auth()->id()) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-pencil-square me-2"></i>Modifier le profil
        </a>
    </div>
</div>

    {{-- Navigation par onglets (Tablist principale) --}}
    <ul class="nav nav-tabs nav-justified mb-5" id="myMainTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link @if(!request()->has('exchange_tab')) active @endif fs-5" id="articles-tab" data-bs-toggle="tab" data-bs-target="#articles-pane" type="button" role="tab" aria-controls="articles-pane" aria-selected="@if(!request()->has('exchange_tab')) true @else false @endif">
                <i class="bi bi-box-seam me-2"></i> Mes Annonces
            </button>
        </li>
        @if (Auth::id() === $user->id)
        <li class="nav-item" role="presentation">
            <button class="nav-link @if(request()->has('exchange_tab')) active @endif fs-5" id="echanges-tab" data-bs-toggle="tab" data-bs-target="#echanges-pane" type="button" role="tab" aria-controls="echanges-pane" aria-selected="@if(request()->has('exchange_tab')) true @else false @endif">
                <i class="bi bi-arrow-left-right me-2"></i> Mes Échanges
            </button>
        </li>
        @endif
    </ul>

    {{-- Contenu des onglets principaux --}}
    <div class="tab-content" id="myMainTabContent">
        {{-- Onglet "Mes Annonces" --}}
        <div class="tab-pane fade @if(!request()->has('exchange_tab')) show active @endif" id="articles-pane" role="tabpanel" aria-labelledby="articles-tab" tabindex="0">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h3 class="mb-0 text-dark">Gérer mes annonces</h3>
                <a href="{{ route('articles.create') }}" class="btn btn-primary d-flex align-items-center">
                    <i class="bi bi-plus-circle-fill me-2"></i> Publier une annonce
                </a>
            </div>

            {{-- Filtres des annonces --}}
            <div class="mb-5 d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                <a href="{{ route('users.articles', $user->id) }}" class="btn btn-outline-primary rounded-pill px-4 py-2 {{ !$status ? 'active' : '' }}">
                    Toutes <span class="badge {{ !$status ? 'bg-primary' : 'bg-secondary' }} ms-2">{{ $allArticlesCount }}</span>
                </a>
                <a href="{{ route('users.articles', ['id' => $user->id, 'status' => 'available']) }}" class="btn btn-outline-success rounded-pill px-4 py-2 {{ $status === 'available' ? 'active' : '' }}">
                    Disponibles <span class="badge {{ $status === 'available' ? 'bg-success' : 'bg-secondary' }} ms-2">{{ $availableArticlesCount }}</span>
                </a>

                {{-- Nouveau filtre "Vendues" (regroupe 'sold' et 'completed') --}}
                <a href="{{ route('users.articles', ['id' => $user->id, 'status' => 'sold']) }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 {{ $status === 'sold' ? 'active' : '' }}">
                    Vendues <span class="badge {{ $status === 'sold' ? 'bg-secondary' : 'bg-dark' }} ms-2">{{ $allSoldArticlesCount }}</span>
                </a>

                {{-- Nouveau filtre "Expédiées" --}}
                <a href="{{ route('users.articles', ['id' => $user->id, 'status' => 'shipped']) }}" class="btn btn-outline-info rounded-pill px-4 py-2 {{ $status === 'shipped' ? 'active' : '' }}">
                    Expédiées <span class="badge {{ $status === 'shipped' ? 'bg-info' : 'bg-dark' }} ms-2">{{ $shippedArticlesCount ?? 0 }}</span>
                </a>
            </div>

            @if($articles->isEmpty())
                <div class="alert alert-info text-center p-4" role="alert">
                    <h4 class="alert-heading"><i class="bi bi-info-circle me-2"></i> Aucune annonce trouvée</h4>
                    <p>Il n'y a actuellement aucune annonce correspondant à votre recherche ou vous n'avez pas encore publié.</p>
                    <hr>
                    <p class="mb-0">Commencez par <a href="{{ route('articles.create') }}" class="alert-link">publier votre première annonce</a> dès maintenant !</p>
                </div>
            @else
                <div class="row row-cols-2 row-cols-md-2 row-cols-lg-4 g-4">
                    @foreach($articles as $article)
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 rounded-4 article-card position-relative">

                                {{-- Indicateur "Vendu" --}}
                                @if($article->is_sold)
                                    <div class="sold-ribbon">VENDU</div>
                                @endif

                                {{-- Indicateur "Mis en avant" --}}
                                @if($article->is_featured)
                                    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 z-1 featured-badge">
                                        <i class="bi bi-star-fill me-1"></i> Mis en avant
                                    </span>
                                @endif

                                {{-- Menu d'actions (3 points) --}}
                                <div class="position-absolute top-0 end-0 m-3 dropdown z-2">
                                    <button class="btn btn-sm btn-light rounded-circle shadow-sm" type="button" id="dropdownMenuButton{{ $article->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $article->id }}">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center" href="{{ route('articles.edit', $article->id) }}">
                                                <i class="bi bi-pencil-square me-2"></i> Modifier
                                            </a>
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item d-flex align-items-center text-danger" data-bs-toggle="modal" data-bs-target="#deleteArticleModal{{ $article->id }}">
                                                <i class="bi bi-trash me-2"></i> Supprimer
                                            </button>
                                        </li>
                                    </ul>
                                </div>

                                <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none text-dark">
                                    {{-- Image de l'article --}}
                                    <div class="article-image-wrapper">
                                        <img src="{{ $article->main_photo }}" class="card-img-top article-image" alt="{{ $article->name }}">
                                    </div>

                                    {{-- Corps de la carte avec flexbox pour le positionnement --}}
                                    <div class="card-body d-flex flex-column p-4">
                                        <h5 class="card-title fw-bold text-truncate mb-2">{{ $article->name }}</h5>
                                        <p class="card-text text-muted small mb-3">{{ Str::limit($article->description, 70) }}</p>

                                        <div class="mt-auto pt-3 border-top">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fs-4 fw-bold text-primary">{{ number_format($article->price, 2) }} €</span>
                                                <small class="text-muted d-flex align-items-center">
                                                    <i class="bi bi-geo-alt-fill me-1"></i>{{ $article->city->name ?? 'N/A' }}
                                                </small>
                                            </div>
                                            <small class="text-muted d-block text-end">
                                                Publié le {{ $article->created_at->isoFormat('LL') }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        {{-- Modal de suppression pour chaque article --}}
                        <div class="modal fade" id="deleteArticleModal{{ $article->id }}" tabindex="-1" aria-labelledby="deleteArticleModalLabel{{ $article->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="deleteArticleModalLabel{{ $article->id }}"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmer la suppression</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Êtes-vous sûr de vouloir supprimer l'annonce "<strong class="text-primary">{{ $article->name }}</strong>" ? Cette action est irréversible.
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-5 d-flex justify-content-center">
                    {{ $articles->links() }}
                </div>
            @endif
        </div> {{-- Fin du tab-pane Articles --}}

        {{-- Onglet "Mes Échanges" --}}
        @if (Auth::id() === $user->id)
        <div class="tab-pane fade @if(request()->has('exchange_tab')) show active @endif" id="echanges-pane" role="tabpanel" aria-labelledby="echanges-tab" tabindex="0">
            <h3 class="mb-4 text-dark">Gérer mes offres d'échange</h3>

            {{-- Sous-navigation pour Offres Reçues / Envoyées --}}
            <ul class="nav nav-pills nav-fill mb-4" id="echangeSubTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if($exchangeTab === 'recues') active @endif" id="recues-tab" data-bs-toggle="tab" data-bs-target="#recues-pane" type="button" role="tab" aria-controls="recues-pane" aria-selected="@if($exchangeTab === 'recues') true @else false @endif">
                        Offres Reçues
                        @if($pendingRecuesCount > 0)
                            <span class="badge bg-danger ms-2">{{ $pendingRecuesCount }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if($exchangeTab === 'envoyees') active @endif" id="envoyees-tab" data-bs-toggle="tab" data-bs-target="#envoyees-pane" type="button" role="tab" aria-controls="envoyees-pane" aria-selected="@if($exchangeTab === 'envoyees') true @else false @endif">
                        Offres Envoyées
                        @if($pendingEnvoyeesCount > 0)
                            <span class="badge bg-primary ms-2">{{ $pendingEnvoyeesCount }}</span>
                        @endif
                    </button>
                </li>
            </ul>

            {{-- Contenu des sous-onglets --}}
            <div class="tab-content" id="echangeSubTabContent">
                {{-- Panneau "Offres Reçues" --}}
                <div class="tab-pane fade @if($exchangeTab === 'recues') show active @endif" id="recues-pane" role="tabpanel" aria-labelledby="recues-tab" tabindex="0">
                    <h4 class="mb-3">Détails des offres reçues</h4>

                    {{-- Filtres de statut pour Offres Reçues --}}
                    <div class="d-flex justify-content-center gap-3 mb-4 flex-wrap">
                        {{-- Définition des classes de badge pour les filtres --}}
                        @php
                            $filterBadgeClass = [
                                App\Enums\OffreEchangeStatus::PENDING->value => 'bg-warning',
                                App\Enums\OffreEchangeStatus::ACCEPTED->value => 'bg-success',
                                App\Enums\OffreEchangeStatus::REJECTED->value => 'bg-danger',
                                App\Enums\OffreEchangeStatus::CANCELLED->value => 'bg-secondary',
                            ];
                        @endphp

                        <a href="{{ route('users.articles', ['id' => $user->id, 'exchange_tab' => 'recues']) }}"
                           class="btn btn-{{ is_null($exchangeStatus) ? 'primary' : 'outline-primary' }} btn-sm">
                            Toutes <span class="badge {{ is_null($exchangeStatus) ? 'bg-light text-dark' : 'bg-primary' }} ms-1">{{ $totalRecuesCount }}</span>
                        </a>
                        <a href="{{ route('users.articles', ['id' => $user->id, 'exchange_tab' => 'recues', 'exchange_status' => App\Enums\OffreEchangeStatus::PENDING->value]) }}"
                           class="btn btn-{{ $exchangeStatus === App\Enums\OffreEchangeStatus::PENDING->value ? 'warning' : 'outline-warning' }} btn-sm">
                            En Attente <span class="badge {{ $exchangeStatus === App\Enums\OffreEchangeStatus::PENDING->value ? 'bg-light text-dark' : $filterBadgeClass[App\Enums\OffreEchangeStatus::PENDING->value] }} ms-1">{{ $pendingRecuesCount }}</span>
                        </a>
                        <a href="{{ route('users.articles', ['id' => $user->id, 'exchange_tab' => 'recues', 'exchange_status' => App\Enums\OffreEchangeStatus::ACCEPTED->value]) }}"
                           class="btn btn-{{ $exchangeStatus === App\Enums\OffreEchangeStatus::ACCEPTED->value ? 'success' : 'outline-success' }} btn-sm">
                            Acceptées <span class="badge {{ $exchangeStatus === App\Enums\OffreEchangeStatus::ACCEPTED->value ? 'bg-light text-dark' : $filterBadgeClass[App\Enums\OffreEchangeStatus::ACCEPTED->value] }} ms-1">{{ $acceptedRecuesCount }}</span>
                        </a>
                        <a href="{{ route('users.articles', ['id' => $user->id, 'exchange_tab' => 'recues', 'exchange_status' => App\Enums\OffreEchangeStatus::REJECTED->value]) }}"
                           class="btn btn-{{ $exchangeStatus === App\Enums\OffreEchangeStatus::REJECTED->value ? 'danger' : 'outline-danger' }} btn-sm">
                            Refusées <span class="badge {{ $exchangeStatus === App\Enums\OffreEchangeStatus::REJECTED->value ? 'bg-light text-dark' : $filterBadgeClass[App\Enums\OffreEchangeStatus::REJECTED->value] }} ms-1">{{ $rejectedRecuesCount }}</span>
                        </a>
                        <a href="{{ route('users.articles', ['id' => $user->id, 'exchange_tab' => 'recues', 'exchange_status' => App\Enums\OffreEchangeStatus::CANCELLED->value]) }}"
                           class="btn btn-{{ $exchangeStatus === App\Enums\OffreEchangeStatus::CANCELLED->value ? 'secondary' : 'outline-secondary' }} btn-sm">
                            Annulées <span class="badge {{ $exchangeStatus === App\Enums\OffreEchangeStatus::CANCELLED->value ? 'bg-light text-dark' : $filterBadgeClass[App\Enums\OffreEchangeStatus::CANCELLED->value] }} ms-1">{{ $cancelledRecuesCount }}</span>
                        </a>
                    </div>


                    @if($offresRecues->isEmpty())
                        <div class="alert alert-info text-center p-4" role="alert">
                            <h4 class="alert-heading"><i class="bi bi-bell me-2"></i> Aucune offre reçue pour le moment.</h4>
                            <p>Lorsque quelqu'un sera intéressé par un de vos articles pour un échange, vous le verrez ici.</p>
                            <hr>
                            <p class="mb-0">Découvrez des articles à échanger <a href="{{ route('echanges.index') }}" class="alert-link">ici</a> !</p>
                        </div>
                    @else
                        <div class="row row-cols-1 g-4">
                            @foreach($offresRecues as $offre)
                                <div class="col">
                                    <div class="card shadow-sm border-0 rounded-4 p-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <h5 class="card-title mb-1">Offre d'échange #{{ $offre->id }}</h5>
                                                    <small class="text-muted">Reçue de <a href="{{ route('users.select', $offre->proposeur->id) }}" class="text-decoration-none">{{ $offre->proposeur->name }}</a> le {{ $offre->created_at->isoFormat('LLL') }}</small>
                                                </div>
                                                <div>
                                                    @php
                                                           $statusClass = [
                                                                App\Enums\OffreEchangeStatus::PENDING->value => 'warning',
                                                                App\Enums\OffreEchangeStatus::ACCEPTED->value => 'success',
                                                                App\Enums\OffreEchangeStatus::REJECTED->value => 'danger',
                                                                App\Enums\OffreEchangeStatus::CANCELLED->value => 'secondary',
                                                            ][$offre->status->value] ?? 'info';
                                                    @endphp
                                                    <span class="badge bg-{{ $statusClass }} fs-6 px-3 py-2">{{ $offre->status->value }}</span>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-items-center mb-3">
                                                <div class="col-md-5">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-gift-fill text-success fs-4 me-2"></i>
                                                        <div class="d-flex flex-column">
                                                            <p class="mb-0">**Vous recevez :**</p>
                                                            @if($offre->echangePropose)
                                                                <a href="{{ route('echanges.show', $offre->echangePropose->id) }}" class="text-decoration-none text-primary fw-bold">{{ $offre->echangePropose->name }}</a>
                                                            @else
                                                                <span class="text-muted fst-italic">Objet non dispo dans la plateforme</span>
                                                                <span class="text-muted fst-italic">(valeur {{ number_format($offre->valeur_proposee, 2) }} €)</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    <i class="bi bi-arrow-left-right text-muted fs-3"></i>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-tag-fill text-danger fs-4 me-2"></i>
                                                        <p class="mb-0">
                                                            **En échange de votre article :**
                                                            <a href="{{ route('echanges.show', $offre->echangeCible->id) }}" class="text-decoration-none text-primary fw-bold">{{ $offre->echangeCible->name }}</a>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="card-text border-top pt-3">
                                                <small class="text-muted fst-italic">{{ Str::limit($offre->message, 150) }}</small>
                                            </p>
                                            <div class="d-flex justify-content-end gap-2 mt-3 border-top pt-3">
                                                <a href="{{ route('offres-echange.show', $offre->id) }}" class="btn btn-outline-info btn-sm">Voir les détails</a>
                                                @if($offre->status === App\Enums\OffreEchangeStatus::PENDING)
                                                    <form action="{{ route('offres-echange.accept', $offre->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm">Accepter</button>
                                                    </form>
                                                    <form action="{{ route('offres-echange.reject', $offre->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-sm">Refuser</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $offresRecues->appends(['exchange_tab' => 'recues', 'exchange_status' => $exchangeStatus])->links() }}
                        </div>
                    @endif
                </div> {{-- Fin du panneau Offres Reçues --}}

             {{-- Panneau "Offres Envoyées" --}}
<div class="tab-pane fade @if($exchangeTab === 'envoyees') show active @endif" id="envoyees-pane" role="tabpanel">
    <h4 class="mb-4">Mes offres envoyées</h4>

    @if($offresEnvoyees->isEmpty())
        <div class="alert alert-info text-center p-5 rounded-4 shadow-sm">
            <i class="bi bi-send display-4 mb-3 text-info"></i>
            <h5>Aucune offre envoyée</h5>
            <p>Vous n'avez pas encore proposé d'échange.</p>
            <a href="{{ route('echanges.index') }}" class="btn btn-primary rounded-pill px-5 mt-3">
                <i class="bi bi-search me-2"></i>Parcourir les annonces
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($offresEnvoyees as $offre)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h5 class="mb-1">Offre #{{ $offre->id }}</h5>
                                    <p class="text-muted mb-0">
                                        Envoyée à <strong>{{ $offre->receveur?->name ?? 'Anonyme' }}</strong>
                                        le {{ $offre->created_at->isoFormat('LL [à] HH:mm') }}
                                    </p>
                                </div>
                                <span class="badge bg-{{ 
                                    $offre->status->value === 'accepted' ? 'success' : 
                                    ($offre->status->value === 'pending' ? 'warning' : 
                                    ($offre->status->value === 'rejected' ? 'danger' : 'secondary'))
                                }} fs-6 px-4 py-2 rounded-pill fw-bold">
                                    {{ ucfirst($offre->status->value) }}
                                </span>
                            </div>

                            <div class="row align-items-center g-5 text-center">
                                <!-- ARTICLE PROPOSÉ PAR MOI (peut être hors BDD) -->
                                <div class="col-md-5">
                                    <p class="small text-muted mb-3 fw-bold">J'AI PROPOSÉ :</p>
                                    @if($offre->echange_propose_id)
                                        <!-- Article dans la BDD -->
                                        @if($offre->echangePropose?->photos->isNotEmpty())
                                            <img src="{{ $offre->echangePropose->photos->first()->url }}"
                                                 class="rounded-4 shadow-sm mb-3"
                                                 style="width: 140px; height: 140px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center mb-3" style="width: 140px; height: 140px;">
                                                <i class="bi bi-box fs-2 text-muted"></i>
                                            </div>
                                        @endif
                                        <p class="fw-bold">{{ $offre->echangePropose->name }}</p>
                                    @else
                                        <!-- Article hors BDD -->
                                        @if($offre->photos_propose_hors_bdd && count($offre->photos_propose_hors_bdd) > 0)
                                            <img src="{{ Storage::url($offre->photos_propose_hors_bdd[0]) }}"
                                                 class="rounded-4 shadow-sm mb-3"
                                                 style="width: 140px; height: 140px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center mb-3" style="width: 140px; height: 140px;">
                                                <i class="bi bi-gift fs-2 text-muted opacity-50"></i>
                                            </div>
                                        @endif
                                        <p class="fw-bold">{{ $offre->description_propose_hors_bdd ?? 'Article proposé' }}</p>
                                    @endif
                                </div>

                                <div class="col-md-2 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-arrow-left-right text-primary fs-1"></i>
                                </div>

                                <!-- ARTICLE QUE JE VEUX RECEVOIR (toujours dans la BDD) -->
                                <div class="col-md-5">
                                    <p class="small text-muted mb-3 fw-bold">EN ÉCHANGE DE :</p>
                                    @if($offre->echangeCible?->photos->isNotEmpty())
                                        <img src="{{ $offre->echangeCible->photos->first()->url }}"
                                             class="rounded-4 shadow-sm mb-3"
                                             style="width: 140px; height: 140px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-4 d-flex align-items-center justify-content-center mb-3" style="width: 140px; height: 140px;">
                                            <i class="bi bi-box fs-2 text-muted"></i>
                                        </div>
                                    @endif
                                    <p class="fw-bold">{{ $offre->echangeCible->name }}</p>
                                </div>
                            </div>

                            @if($offre->message)
                                <div class="mt-4 pt-3 border-top">
                                    <p class="text-muted fst-italic mb-0">"{{ Str::limit($offre->message, 200) }}"</p>
                                </div>
                            @endif

                            <div class="text-end mt-4">
                                <a href="{{ route('offres-echange.show', $offre->id) }}" class="btn btn-outline-primary rounded-pill px-5">
                                    Voir les détails
                                </a>
                                @if($offre->status === App\Enums\OffreEchangeStatus::PENDING)
                                    <form action="{{ route('offres-echange.cancel', $offre->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-warning rounded-pill px-4 ms-2">
                                            Annuler
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $offresEnvoyees->appends(['exchange_tab' => 'envoyees', 'exchange_status' => $exchangeStatus])->links('vendor.pagination.bootstrap-5') }}
        </div>
    @endif
</div>{{-- Fin du panneau Offres Envoyées --}}
            </div> {{-- Fin du tab-content echangeSubTabContent --}}
        </div> {{-- Fin du tab-pane Echanges --}}
        @endif
    </div> {{-- Fin du tab-content myMainTabContent --}}
</div>
@endsection
@section('scripts')
@parent
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var urlParams = new URLSearchParams(window.location.search);
        var exchangeTab = urlParams.get('exchange_tab');
        var echangeSubTabs = new bootstrap.Tab(document.getElementById('echanges-tab'));

        if (exchangeTab) {
            // Activer l'onglet principal "Mes Échanges"
            echangeSubTabs.show();

            // Activer le bon sous-onglet (reçues ou envoyées)
            var targetSubTabId = exchangeTab + '-tab';
            var targetSubTabElement = document.getElementById(targetSubTabId);
            if (targetSubTabElement) {
                var subTab = new bootstrap.Tab(targetSubTabElement);
                subTab.show();
            }
        }
    });
</script>
@endsection

@section('styles')
<style>
    /* Vos styles existants */
    body { background-color: #f8f9fa; }
    .container { max-width: 1200px; }
    .display-6 { font-size: 2.5rem; }
    .btn-lg { padding: 0.75rem 1.5rem; font-size: 1.1rem; }

    /* Styles pour les nav-tabs principales */
    .nav-tabs {
        border-bottom: 2px solid #dee2e6; /* Ligne sous les onglets */
    }
    .nav-tabs .nav-item {
        margin-bottom: -2px; /* Pour que l'onglet actif "morde" sur la ligne */
    }
    .nav-tabs .nav-link {
        color: #6c757d; /* Couleur du texte des onglets inactifs */
        border: 2px solid transparent; /* Bordures transparentes par défaut */
        border-bottom-color: #dee2e6; /* Ligne du bas visible */
        border-radius: 0.5rem 0.5rem 0 0;
        transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        padding: 0.75rem 1.25rem; /* Ajustement du padding */
    }
    .nav-tabs .nav-link:hover:not(.active) {
        border-color: #e9ecef #e9ecef #dee2e6;
        color: var(--bs-primary);
        background-color: #f8f9fa; /* Léger fond au survol */
    }
    .nav-tabs .nav-link.active {
        color: var(--bs-primary); /* Couleur primaire pour l'onglet actif */
        background-color: #fff;
        border-color: var(--bs-primary) var(--bs-primary) #fff; /* Bordures colorées et fond blanc pour actif */
        font-weight: bold;
    }
    .nav-tabs .nav-link i {
        color: inherit; /* L'icône hérite de la couleur du texte de l'onglet */
    }

    /* Styles pour les nav-pills (sous-onglets des échanges) */
    .nav-pills .nav-link {
        background-color: #e9ecef; /* Fond clair pour les pilules inactives */
        color: #495057; /* Texte sombre */
        margin-right: 0.5rem; /* Espace entre les pilules */
        border-radius: 0.75rem; /* Bords arrondis */
        transition: background-color 0.2s ease, color 0.2s ease;
        font-weight: 500;
        padding: 0.7rem 1.2rem;
    }
    .nav-pills .nav-link.active {
        background-color: var(--bs-primary); /* Couleur primaire pour la pilule active */
        color: white;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    .nav-pills .nav-link.active .badge {
        background-color: rgba(255, 255, 255, 0.3) !important;
        color: white !important;
    }
    .nav-pills .nav-link:hover:not(.active) {
        background-color: #dee2e6;
        color: var(--bs-primary);
    }
    /* Styles pour les badges dans les nav-pills */
    .nav-pills .badge {
        font-size: 0.7em; /* Taille légèrement plus petite */
        padding: 0.3em 0.6em;
        line-height: 1;
        vertical-align: middle;
        margin-left: 0.5em;
        border-radius: 0.375rem;
    }

    /* Styles des filtres (existants) */
    .btn-outline-primary.active,
    .btn-outline-success.active,
    .btn-outline-secondary.active {
        background-color: var(--bs-primary);
        color: white;
        border-color: var(--bs-primary);
    }
    .btn-outline-primary.active .badge,
    .btn-outline-success.active .badge,
    .btn-outline-secondary.active .badge {
        background-color: rgba(255, 255, 255, 0.3) !important;
        color: white !important;
    }

    /* Styles des cartes d'annonce (existants) */
    .article-card {
        border-radius: 1rem;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background-color: #ffffff;
        display: flex;
        flex-direction: column;
    }
    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    .article-image-wrapper {
        height: 180px; /* Hauteur fixe pour l'image */
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f0f2f5;
    }
    .article-image {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Recadre l'image pour qu'elle couvre la zone */
        transition: transform 0.3s ease;
    }
    .article-card:hover .article-image {
        transform: scale(1.05);
    }

    /* Ruban "VENDU" */
    .sold-ribbon {
        position: absolute;
        top: 15px;
        left: -20px;
        background-color: #dc3545; /* Couleur rouge Bootstrap */
        color: white;
        padding: 5px 20px;
        font-weight: bold;
        font-size: 0.85rem;
        text-transform: uppercase;
        transform: rotate(-45deg);
        transform-origin: 0% 100%;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        z-index: 10;
        width: 120px; /* Largeur du ruban */
        text-align: center;
    }

    .featured-badge {
        border-bottom-right-radius: 0;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        padding: 0.5em 0.8em;
    }

    /* Styles spécifiques pour les filtres d'échange */
    .btn.btn-sm.btn-primary .badge {
        background-color: rgba(255, 255, 255, 0.3) !important;
        color: white !important;
    }
</style>
@endsection