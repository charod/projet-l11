@extends('layouts.app2')

@section('content')
<div class="container py-4 py-md-5">

 {{-- En-tête de la section principale --}}
<div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4 pb-4 border-bottom">
    <div class="d-flex align-items-center">
        <div class="me-4 position-relative">
            <img class="rounded-circle border border-4 border-white shadow" 
                 src="{{ auth()->user()->avatar ? asset('storage/avatars/'.auth()->user()->avatar) : asset('img/undraw_profile.svg') }}" 
                 alt="Photo de profil" 
                 style="width: 90px; height: 90px; object-fit: cover;">
            <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-3 border-white rounded-circle shadow-sm"></span>
        </div>

        <div>
            <h2 class="mb-1 text-indigo-night fw-800">Mon Espace</h2>
            <p class="text-muted mb-0">Ravi de vous revoir, <span class="fw-bold text-primary-indigo">{{ auth()->user()->name }}</span></p>
        </div>
    </div>

    <div class="mt-3 mt-md-0">
        <a href="{{ route('users.edit', auth()->id()) }}" class="btn btn-edit-profile rounded-pill px-4">
            <i class="bi bi-pencil-square me-2"></i>Modifier le profil
        </a>
    </div>
</div>

{{-- Navigation Principale --}}
<ul class="nav nav-tabs border-0 mb-4" id="myMainTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link @if(!request()->has('exchange_tab')) active @endif" id="articles-tab" data-bs-toggle="tab" data-bs-target="#articles-pane" type="button">
            <i class="bi bi-box-seam me-2"></i>Mes Annonces
        </button>
    </li>
    @if (Auth::id() === $user->id)
    <li class="nav-item">
        <button class="nav-link @if(request()->has('exchange_tab')) active @endif" id="echanges-tab" data-bs-toggle="tab" data-bs-target="#echanges-pane" type="button">
            <i class="bi bi-arrow-left-right me-2"></i>Mes Échanges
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

    {{-- Bouton Filtre avec Dropdown --}}
<div class="mb-4 d-flex justify-content-center justify-content-md-start">
    <div class="dropdown">
        <button class="btn btn-white shadow-sm border rounded-pill px-4 py-2 d-flex align-items-center dropdown-toggle" 
                type="button" 
                id="filterDropdown" 
                data-bs-toggle="dropdown" 
                aria-expanded="false">
            <i class="bi bi-funnel me-2 text-primary"></i> 
            <span class="fw-bold">Filtrer les annonces :</span>
            <span class="ms-2 text-muted small">
                @if(!$status) Toutes @elseif($status === 'available') Disponibles @elseif($status === 'sold') Vendues @else Expédiées @endif
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" aria-labelledby="filterDropdown">
            <li>
                <a class="dropdown-item py-2 d-flex align-items-center justify-content-between {{ !$status ? 'active' : '' }}" 
                   href="{{ route('users.articles', $user->id) }}">
                    <span><i class="bi bi-grid-fill me-2 opacity-50"></i> Toutes</span>
                    <span class="badge bg-light text-dark ms-3">{{ $allArticlesCount }}</span>
                </a>
            </li>
            <li><hr class="dropdown-divider opacity-50"></li>
            <li>
                <a class="dropdown-item py-2 d-flex align-items-center justify-content-between {{ $status === 'available' ? 'active' : '' }}" 
                   href="{{ route('users.articles', ['id' => $user->id, 'status' => 'available']) }}">
                    <span><i class="bi bi-check-circle-fill me-2 text-success"></i> Disponibles</span>
                    <span class="badge bg-success-subtle text-success ms-3">{{ $availableArticlesCount }}</span>
                </a>
            </li>
            <li>
                <a class="dropdown-item py-2 d-flex align-items-center justify-content-between {{ $status === 'sold' ? 'active' : '' }}" 
                   href="{{ route('users.articles', ['id' => $user->id, 'status' => 'sold']) }}">
                    <span><i class="bi bi-bag-check-fill me-2 text-secondary"></i> Vendues</span>
                    <span class="badge bg-secondary-subtle text-secondary ms-3">{{ $allSoldArticlesCount }}</span>
                </a>
            </li>
            <li>
                <a class="dropdown-item py-2 d-flex align-items-center justify-content-between {{ $status === 'shipped' ? 'active' : '' }}" 
                   href="{{ route('users.articles', ['id' => $user->id, 'status' => 'shipped']) }}">
                    <span><i class="bi bi-truck me-2 text-info"></i> Expédiées</span>
                    <span class="badge bg-info-subtle text-info ms-3">{{ $shippedArticlesCount ?? 0 }}</span>
                </a>
            </li>
        </ul>
    </div>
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
        <div class="card border-0 bg-transparent h-100 shadow-sm-hover transition-all article-card mobile-touch-area position-relative"
             data-article-id="{{ $article->id }}">

            <!-- HEADER : Utilisateur + Menu (visible seulement sur desktop) -->
            <div class="d-flex align-items-center mb-2 px-1">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                     style="width: 24px; height: 24px; background-color: {{ '#' . substr(md5($article->user->name), 0, 6) }}; font-size: 0.7rem;">
                    {{ strtoupper(substr($article->user->name, 0, 1)) }}
                </div>
                <span class="ms-2 fw-600 text-dark text-truncate" style="font-size: 0.8rem; max-width: 80px;">{{ $article->user->name }}</span>

                <!-- MENU 3 POINTS : Visible seulement sur desktop (≥ 768px) -->
                <div class="ms-auto position-relative d-none d-md-block" style="z-index: 1050;">
                    <button class="btn btn-link text-muted p-0 trigger-menu"
                            type="button"
                            id="dropdownMenuButton{{ $article->id }}"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="true"
                            aria-expanded="false">
                        <i class="bi bi-three-dots-vertical fs-5"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-1"
                        aria-labelledby="dropdownMenuButton{{ $article->id }}">
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('articles.edit', $article->id) }}">
                                <i class="bi bi-pencil me-2 text-primary"></i> Modifier
                            </a>
                        </li>
                        <li><hr class="dropdown-divider opacity-50"></li>
                        <li>
                            <button type="button" class="dropdown-item py-2 d-flex align-items-center text-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteArticleModal{{ $article->id }}">
                                <i class="bi bi-trash me-2"></i> Supprimer
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- LIEN PRINCIPAL (Image + Infos) -->
            <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none">
                <!-- Image -->
                <div class="position-relative rounded-4 overflow-hidden mb-2 shadow-sm" style="height: 180px; background: #f8f9fa;">
                    <img src="{{ $article->main_photo }}"
                         class="w-100 h-100 object-fit-cover {{ $article->is_sold ? 'grayscale' : '' }}"
                         alt="{{ $article->name }}">

                    <!-- Badges -->
                    <div class="position-absolute top-0 start-0 m-2 z-2">
                        @if($article->is_sold)
                            <div class="sold-badge-pulse bg-danger text-white px-2 py-1 rounded shadow-sm fw-bold" style="font-size: 0.6rem;">VENDU</div>
                        @elseif($article->is_featured && $article->featured_until && $article->featured_until->isFuture())
                            <span class="badge bg-warning text-dark shadow-sm rounded-pill px-2 py-1" style="font-size: 0.6rem;">
                                <i class="bi bi-star-fill me-1"></i>Boosté
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Infos -->
                <div class="px-1">
                    <h6 class="fw-500 text-dark mb-1 text-truncate" style="font-size: 0.9rem;">{{ $article->name }}</h6>
                    <div class="fw-800 text-dark mb-1" style="font-size: 1.05rem;">
                        {{ number_format((float) $article->price, 0, ',', ' ') }} €
                    </div>
                    <div class="text-muted d-flex align-items-center" style="font-size: 10px;">
                        <span class="text-truncate">{{ $article->city->name ?? 'France' }}</span>
                        <span class="mx-1">•</span>
                        <span>{{ $article->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </a>

            <!-- BOUTON BOOSTER -->
            @if(!$article->is_sold && !($article->is_featured && $article->featured_until && $article->featured_until->isFuture()))
                <div class="mt-2 px-1" style="z-index: 10;">
                    <form action="{{ route('premium.checkout') }}" method="POST" onclick="event.stopPropagation();">
                        @csrf
                        <input type="hidden" name="type" value="article">
                        <input type="hidden" name="article_id" value="{{ $article->id }}">
                        <button type="submit" class="btn btn-warning btn-sm w-100 py-1 rounded-pill shadow-sm fw-bold" style="font-size: 0.7rem;">
                            <i class="bi bi-rocket-takeoff-fill me-1"></i> Booster
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- MODALE DE SUPPRESSION (unique par article) -->
    <div class="modal fade" id="deleteArticleModal{{ $article->id }}" tabindex="-1" aria-hidden="true" style="z-index: 2000;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4 text-center p-3">
                <div class="text-danger mb-2"><i class="bi bi-exclamation-circle-fill fs-1"></i></div>
                <h5 class="fw-bold">Supprimer ?</h5>
                <p class="text-muted small">Voulez-vous vraiment supprimer "<strong>{{ $article->name }}</strong>" ?</p>
                <div class="d-grid gap-2">
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100 rounded-pill">Supprimer</button>
                    </form>
                    <button type="button" class="btn btn-light w-100 rounded-pill" data-bs-dismiss="modal">Annuler</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
                </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const isMobile = window.innerWidth < 768;

    // 1. Gestion des 3 points (uniquement sur desktop/tablette)
    if (!isMobile) {
        document.querySelectorAll('.trigger-menu').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const dropdown = bootstrap.Dropdown.getOrCreateInstance(this);
                dropdown.toggle();
            });
        });
    }

    // 2. Gestion mobile : appui long ou swipe pour ouvrir modale suppression
    if (isMobile) {
        document.querySelectorAll('.mobile-touch-area').forEach(card => {
            let touchStartX = 0;
            let pressTimer;

            card.addEventListener('touchstart', e => {
                touchStartX = e.changedTouches[0].screenX;
                pressTimer = setTimeout(() => {
                    const articleId = card.getAttribute('data-article-id');
                    const modalElem = document.getElementById('deleteArticleModal' + articleId);
                    if (modalElem) {
                        const modal = new bootstrap.Modal(modalElem);
                        modal.show();
                        if (navigator.vibrate) navigator.vibrate(40);
                    }
                }, 700);
            }, { passive: true });

            card.addEventListener('touchend', e => {
                clearTimeout(pressTimer);
                const touchEndX = e.changedTouches[0].screenX;
                if (touchStartX - touchEndX > 100) { // Swipe droite → gauche
                    const articleId = card.getAttribute('data-article-id');
                    const modalElem = document.getElementById('deleteArticleModal' + articleId);
                    if (modalElem) {
                        const modal = new bootstrap.Modal(modalElem);
                        modal.show();
                    }
                }
            }, { passive: true });

            card.addEventListener('touchmove', () => clearTimeout(pressTimer), { passive: true });
        });
    }

    // 3. Gestion onglets exchange (inchangé)
    const urlParams = new URLSearchParams(window.location.search);
    const exchangeTab = urlParams.get('exchange_tab');
    const echangeSubTabsElem = document.getElementById('echanges-tab');

    if (exchangeTab && echangeSubTabsElem) {
        const echangeSubTabs = new bootstrap.Tab(echangeSubTabsElem);
        echangeSubTabs.show();

        const targetSubTabId = exchangeTab + '-tab';
        const targetSubTabElement = document.getElementById(targetSubTabId);
        if (targetSubTabElement) {
            const subTab = new bootstrap.Tab(targetSubTabElement);
            subTab.show();
        }
    }
});
</script>
@endsection

@section('styles')
<style>
    /* --- VARIABLES GLOBALES --- */
    :root {
        --primary-indigo: #4f46e5;
        --deep-indigo: #1e1b4b;
        --secondary-emerald: #10b981;
        --lb-gray: #64748b;
        --soft-indigo: #eef2ff;
        --soft-emerald: #ecfdf5;
    }

    body { background-color: #f8fafc; color: var(--deep-indigo); }
    .display-6 { font-weight: 800; color: var(--deep-indigo); }

    /* --- NAV TABS (Onglets Principaux : Ventes, Échanges, Dons) --- */
    .nav-tabs {
        border-bottom: 2px solid #e2e8f0;
        gap: 0.5rem;
    }

    .nav-tabs .nav-link {
        color: var(--lb-gray);
        border: none;
        border-bottom: 3px solid transparent;
        padding: 1rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
.btn-white {
        background: #fff;
        transition: all 0.2s ease;
    }
    .btn-white:hover {
        background: #f8f9fa;
        border-color: #0d6efd !important;
        transform: translateY(-1px);
    }
    .dropdown-item.active {
        background-color: #f0f7ff !important;
        color: #0d6efd !important;
    }
    /* État au survol */
    .nav-tabs .nav-link:hover:not(.active) {
        color: var(--primary-indigo);
        background-color: var(--soft-indigo);
        border-radius: 0.75rem 0.75rem 0 0;
    }

    /* Onglet Actif (Indigo) */
    .nav-tabs .nav-link.active {
        color: var(--primary-indigo) !important;
        background-color: transparent;
        border-bottom: 3px solid var(--primary-indigo);
        font-weight: 700;
    }

    /* --- NAV PILLS (Sous-onglets : En cours, Terminés, etc.) --- */
    .nav-pills {
        background-color: #f1f5f9;
        padding: 0.4rem;
        border-radius: 1rem;
        display: inline-flex;
    }

    .nav-pills .nav-link {
        background-color: transparent;
        color: var(--lb-gray);
        border-radius: 0.75rem;
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    /* Pilule Active (Indigo) */
    .nav-pills .nav-link.active {
        background-color: #ffffff !important;
        color: var(--primary-indigo) !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    /* --- BADGES DANS LES ONGLETS --- */
    .badge-count {
        background-color: var(--soft-indigo);
        color: var(--primary-indigo);
        margin-left: 8px;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
    }

    .nav-link.active .badge-count {
        background-color: var(--primary-indigo);
        color: white;
    }

    /* --- CARTES D'ANNONCES --- */
    .article-card {
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background-color: #ffffff;
    }

    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(30, 27, 75, 0.1);
        border-color: var(--primary-indigo);
    }

    .article-image-wrapper {
        height: 200px;
        position: relative;
        background-color: #f1f5f9;
    }

    /* Filtre pour articles vendus/indisponibles */
    .grayscale-filter {
        filter: grayscale(1) contrast(0.8) opacity(0.6) !important;
    }

    /* --- BADGE VENDU (Pulse) --- */
    .sold-badge-pulse {
        background-color: #ef4444 !important; /* Rouge moderne */
        color: white !important;
        padding: 6px 14px;
        font-weight: 700;
        font-size: 0.7rem;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
        animation: pulse-red 2s infinite;
        border: 2px solid white !important;
    }

    @keyframes pulse-red {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    /* --- BOUTONS D'ACTION (Éditer, Supprimer) --- */
.text-indigo-night { color: #1e1b4b; }
    .fw-800 { font-weight: 800; }
    
    /* Bouton Modifier Profil */
    .btn-edit-profile {
        background-color: white;
        border: 2px solid #e2e8f0;
        color: var(--lb-gray);
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-edit-profile:hover {
        border-color: var(--primary-indigo);
        color: var(--primary-indigo);
    }
/* Animation Badge Vendu */
.sold-badge-pulse {
    animation: pulse-red 2s infinite;
}

@keyframes pulse-red {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
}

.grayscale {
    filter: grayscale(100%);
    opacity: 0.7;
}

/* Optimisation tactile */
.mobile-touch-area {
    touch-action: pan-y;
    -webkit-user-drag: none;
}
    /* Bouton Émeraude (Créer) */
    .btn-emerald {
        background-color: var(--secondary-emerald);
        color: white;
        border: none;
        font-weight: 700;
        padding: 10px 20px;
    }
    .btn-emerald:hover {
        background-color: #059669;
        color: white;
        transform: translateY(-2px);
    }

    /* Conteneur des filtres (Pilules) */
    .nav-pills-container {
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 5px;
    }

    /* Style des Cartes dans l'espace perso */
    .article-card {
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9 !important;
    }
    
    .article-card .card-title {
        color: var(--deep-indigo);
        font-size: 1rem;
    }

    /* Dropdown menu (3 points) */
    .btn-light.rounded-circle {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border: 1px solid #f1f5f9;
    }

    /* Booster Button */
    .btn-warning {
        background-color: #fffbeb !important;
        color: #92400e !important;
        border: 1px solid #fde68a !important;
    }
    .btn-warning:hover {
        background-color: #fef3c7 !important;
    }
</style>
@endsection