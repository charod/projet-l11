<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

@section('meta_tags')
    @if(isset($article))
        <meta property="og:title" content="{{ $article->title }}" />
        <meta property="og:description" content="{{ Str::limit($article->description, 150) }}" />
        <meta property="og:url" content="{{ url()->current() }}" />
        @if($article->photos->isNotEmpty())
            <meta property="og:image" content="{{ asset('storage/' . $article->photos->first()->url) }}" />
        @else
            <meta property="og:image" content="{{ asset('images/default-placeholder.jpg') }}" />
        @endif
    @endif
@endsection

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('assets/css/owl-carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/lightbox.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <link href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" rel="stylesheet">

    <link href="{{ asset('assets/css/font-awesome.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/templatemo-klassy-cafe.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        .site-footer {
            background-color: #e74545;
            color: #fff;
            padding: 20px 0;
            margin-top: auto;
        }
        .site-footer .logo img {
            max-height: 40px;
        }
        #map-container {
            margin-top: 2rem;
        }
        #map {
            height: 400px;
            width: 100%;
            border-radius: 0 0 0.75rem 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        /* Début : Styles pour le nouveau menu du bas */
        .fixed-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: rgb(255, 255, 255);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
        }
        .fixed-bottom-nav .nav-item {
            text-align: center;
            width: 33.33%;
        }
        .fixed-bottom-nav .nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #c20303;
            text-decoration: none;
            font-size: 0.8rem;
        }
        .fixed-bottom-nav .nav-link .icon {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        /* Augmenter le padding du body pour que le contenu ne soit pas masqué par le menu fixe */
        body {
            padding-bottom: 70px; /* Ajustez cette valeur si nécessaire */
        }
        /* Fin : Styles pour le nouveau menu du bas */
 .custom-arrow-icon {
    font-size: 2rem; /* Rend l'icône plus grosse */
    border: 2px solid rgb(186, 66, 66); /* Ajoute une bordure carrée */
    padding: 5px; /* Ajoute de l'espace autour de l'icône */
    border-radius: 5px; /* Ajoute des coins légèrement arrondis */
}

.back-arrow-link {
    color: rgb(242, 9, 9); /* S'assure que la flèche et le carré sont noirs */
    text-decoration: none;
}
    </style>

    <title>@yield('title', 'L\'okazcoin - Le coin des bonnes affaires')</title>

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">
<header class="header-area header-sticky">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Pour les erreurs de validation de formulaire Laravel --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
     <a href="javascript:history.back()" class="back-arrow-link d-flex align-items-center me-3">
                      <i class="bi bi-arrow-left custom-arrow-icon"></i>
                    </a>
     <div class="container">
        <div class="row">
            <div class="col-12">
 <nav class="navbar navbar-expand-lg navbar-light bg-light main-nav">
    <div class="container-fluid">
        <a class="navbar-brand logo" href="{{ url('/') }}">
            <img src="{{ asset('assets/images/okazcoin.png') }}"
                 alt="Logo Okazcoin"
                 style="width: 200px; height: auto; background-color: white; padding: 2px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav d-flex align-items-center">
                @auth
                <li class="nav-item dropdown no-arrow mx-1">
                    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-bell fa-fw"></i>
                        @if(isset($navbarNotifications) && $navbarNotifications->count() > 0)
                            <span class="badge badge-danger badge-counter">{{ $navbarNotifications->count() }}</span>
                        @endif
                    </a>
                    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                        <h6 class="dropdown-header">Centre d'alertes</h6>
                        @forelse ($navbarNotifications as $notification)
                            @php
                                $route = '#';
                                $icon = 'fas fa-info-circle';
                                $message = 'Nouvelle notification';
                                $bgColor = 'bg-primary';

                                $data = $notification->data;
                                $conversationId = $data['conversation_id'] ?? null;
                                $conversationRouteName = $data['conversation_route_name'] ?? 'messages.show_conversation';

                                if ($notification->type === 'App\Notifications\MessageReceived') {
                                    if (isset($data['type'])) {
                                        if ($data['type'] === 'article_message') {
                                            $route = $conversationId ? route($conversationRouteName, ['conversation' => $conversationId]) : '#';
                                            $icon = 'fas fa-comment-alt';
                                            $message = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') . ' concernant l\'article : ' . ($data['article_name'] ?? 'N/A');
                                        } elseif ($data['type'] === 'echange_message') {
                                            $route = $conversationId ? route($conversationRouteName, ['conversation' => $conversationId]) : '#';
                                            $icon = 'fas fa-exchange-alt';
                                            $message = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') . ' concernant l\'échange : ' . ($data['echange_name'] ?? 'N/A');
                                            $bgColor = 'bg-info';
                                        } else {
                                            $route = $conversationId ? route($conversationRouteName, ['conversation' => $conversationId]) : '#';
                                            $icon = 'fas fa-envelope';
                                            $message = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu');
                                        }
                                    }
                                } elseif ($notification->type === 'App\Notifications\NewDisputeNotification') {
                                    $route = route('disputes.show', $data['dispute_id']);
                                    $icon = 'fas fa-exclamation-triangle';
                                    $bgColor = 'bg-warning';
                                    $message = 'Nouveau litige créé';
                                } elseif ($notification->type === 'App\Notifications\DisputeResolvedNotification') {
                                    $route = route('disputes.show', $data['dispute_id']);
                                    $icon = 'fas fa-check-circle';
                                    $bgColor = 'bg-success';
                                    $message = 'Litige résolu';
                                }
                            @endphp
                            <a class="dropdown-item d-flex align-items-center" href="{{ $route }}">
                                <div class="mr-3">
                                    <div class="icon-circle {{ $bgColor }}">
                                        <i class="{{ $icon }} text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">{{ \Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y') }}</div>
                                    <span class="font-weight-bold">{{ $message }}</span>
                                </div>
                            </a>
                        @empty
                            <a class="dropdown-item text-center small text-gray-500">Aucune notification</a>
                        @endforelse
                        <a class="dropdown-item text-center small text-gray-500" href="{{ route('notifications.index') }}">Voir toutes les alertes</a>
                    </div>
                </li>
                @endauth
                {{-- <li class="nav-item">
                    <a class="nav-link" href="/mon-compte">Mon Compte</a>
                </li> --}}
            </ul>
        </div>
    </div>
</nav>
            </div>
        </div>
    </div>
</header>

    <div id="top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-content">
                        <div class="inner-content">
                            <h4>L'OkazDuCoin</h4>
                            <h6>Le Coin des bonnes Affaires</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="main-content flex-grow-1 py-4">
        <div class="container">
            @yield('content')
            
        </div>
    </main>
@php
    use App\Enums\ArticleStatus;
@endphp
{{-- DEBUG temporaire (retire-le après tests) --}}


<nav class="fixed-bottom-nav">
    {{-- Bouton Accueil - Toujours visible --}}
    <div class="nav-item">
        <a href="{{ route('articles.index') }}" class="nav-link">
            <i class="fas fa-home icon"></i>
            <span>Accueil</span>
        </a>
    </div>

    <div class="nav-item">
        <a href="{{ route('articles.create-selection') }}" class="nav-link">
            <i class="fas fa-plus-circle icon"></i>
            <span>Ajouter</span>
        </a>
    </div>

    {{-- Liens pour utilisateurs connectés uniquement --}}
    @auth
        {{-- Vérifie si $echange est défini (on est sur une page d'article) --}}
        @if(isset($echange))
            @php
              

                $isAvailable       = $echange->status === \App\Enums\EchangeStatus::AVAILABLE;
                $isReserved        = $echange->status === \App\Enums\EchangeStatus::RESERVED;
                $isExchanged       = $echange->status === \App\Enums\EchangeStatus::EXCHANGED;
                $isSold            = $echange->status === \App\Enums\EchangeStatus::SOLD;
                $isRetired         = $echange->status === \App\Enums\EchangeStatus::RETIRED;
                $isPending         = $echange->status === \App\Enums\EchangeStatus::PENDING; // Assurez-vous d'avoir 'PENDING' dans votre Enum
                $isFinalStatus     = $isExchanged || $isSold || $isRetired;

                // Vérifier si l'utilisateur connecté a déjà une demande de réservation en attente pour cet article
                $userHasPendingReservationRequest = \App\Models\ReservationRequest::where('echange_id', $echange->id)
                                                                                  ->where('requester_id', Auth::id())
                                                                                  ->where('status', \App\Enums\ReservationRequestStatus::PENDING->value)
                                                                                  ->exists();

                // Vérifier si l'utilisateur connecté a déjà une offre d'échange en attente pour cet article
                $userHasPendingExchangeOffer = \App\Models\OffreEchange::where('echange_cible_id', $echange->id)
                                                                        ->where('proposeur_id', Auth::id())
                                                                        ->where('status', \App\Enums\OffreEchangeStatus::PENDING->value)
                                                                        ->exists();
            @endphp

            {{-- Si CE N'EST PAS l'article du user connecté --}}
            @if(Auth::id() !== $echange->user_id)
                {{-- Boutons pour article non-propriétaire --}}

                {{-- Bloc de la demande de réservation --}}
                @if($isAvailable || $isPending) {{-- Le bouton s'affiche si disponible ou en attente --}}
                    @if(!$userHasPendingReservationRequest)
                        <div class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="modal" data-bs-target="#requestReservationModal">
                                <i class="bi bi-bookmark-fill icon"></i>
                                <span>Demander la réservation</span>
                            </button>
                        </div>
                    @else
                        <div class="nav-item">
                            <span class="nav-link text-info">
                                <i class="bi bi-hourglass-split icon"></i>
                                <span>Demande de Réservation en attente</span>
                            </span>
                        </div>
                    @endif
                @elseif($isReserved)
                    <div class="nav-item">
                        <span class="nav-link text-warning">
                            <i class="bi bi-hourglass-split icon"></i>
                            <span>Réservé</span>
                        </span>
                    </div>
                @elseif($isFinalStatus) {{-- Si l'article est échangé, vendu ou retiré --}}
                    <div class="nav-item">
                        <span class="nav-link text-danger">
                            <i class="bi bi-bag-check-fill icon"></i>
                            <span>{{ $echange->status->label() }}</span> {{-- Utiliser ->label() directement sur l'enum --}}
                        </span>
                    </div>
                @endif

                {{-- Bloc de l'offre d'échange --}}
                @if(!$isFinalStatus) {{-- Le bouton s'affiche tant que l'article n'est pas dans un statut final --}}
                    @if(!$userHasPendingExchangeOffer)
                        <div class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="modal" data-bs-target="#proposeExchangeModal">
                                <i class="fas fa-exchange-alt icon"></i>
                                <span>Faire une offre d'échange</span>
                            </button>
                        </div>
                    @else
                        <div class="nav-item">
                            <span class="nav-link text-info">
                                <i class="bi bi-arrow-left-right icon"></i>
                                <span>Offre d'échange en attente</span>
                            </span>
                        </div>
                    @endif
                @endif

                {{-- Bouton "Messages" --}}
                <div class="nav-item">
                    <a href="{{ route('messages.index', $echange->user->id) }}" class="nav-link">
                        <i class="bi bi-chat-dots-fill icon"></i>
                        <span>Messages</span>
                    </a>
                </div>
            @else
                {{-- Si C'EST l'article du user connecté (le propriétaire) --}}
                @if($isReserved)
                    <div class="nav-item">
                        <span class="nav-link text-warning">
                            <i class="bi bi-hourglass-split icon"></i>
                            <span> Article Réservé</span>
                        </span>
                    </div>
              
                @elseif($isPending)
                    <div class="nav-item">
                        <span class="nav-link text-info">
                            <i class="bi bi-hourglass-split icon"></i>
                            <span>En attente de votre validation</span>
                        </span>
                    </div>
                @elseif($isFinalStatus)
                    <div class="nav-item">
                        <span class="nav-link text-danger">
                            <i class="bi bi-bag-check-fill icon"></i>
                            <span>Votre article est {{ $echange->status->label() }}</span>
                        </span>
                    </div>
                @endif
              
            @endif
        @endif
    @endauth
    {{-- Mon compte / Connexion - Toujours visible --}}
    <div class="nav-item">
        @auth
            <a href="{{ route('users.show', Auth::user()->id) }}" class="nav-link">
                <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}" alt="Photo de profil" style="width:30px;height:30px;">
                <span>Mon compte</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="nav-link">
                <i class="fas fa-user-circle icon"></i>
                <span>Connexion</span>
            </a>
        @endauth
    </div>
</nav>
<div class="modal fade" id="createSearchAlertModal" tabindex="-1" aria-labelledby="createSearchAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSearchAlertModalLabel">Créer une alerte de recherche</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('search.subscribe') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @auth
                        <p>Entrez le mot-clé ou la phrase pour laquelle vous souhaitez recevoir une notification lorsqu'un nouvel article correspondant sera disponible.</p>
                        <div class="mb-3">
                            <label for="searchQueryInput" class="form-label">Votre recherche :</label>
                            <input type="text" class="form-control" id="searchQueryInput" name="search_query" placeholder="Ex: iPhone 13, Guitare Fender, etc." required minlength="3" maxlength="255">
                            <div class="form-text">Soyez aussi précis que possible pour de meilleurs résultats.</div>
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-1"></i> Vous devez être <a href="{{ route('login') }}">connecté</a> pour créer des alertes de recherche.
                        </div>
                    @endauth
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    @auth
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-bell me-1"></i> M'alerter
                        </button>
                    @endauth
                </div>
            </form>
        </div>
    </div>
</div>
{{-- MODALE POUR PROPOSER UN ÉCHANGE --}}
<div class="modal fade" id="proposeExchangeModal" tabindex="-1" aria-labelledby="proposeExchangeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="proposeExchangeModalLabel">Proposer un échange pour "{{ $echange->name }}"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('offre_echanges.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Article que vous souhaitez obtenir (celui de {{ $echange->user->name ?? 'cet utilisateur' }}):</label>
                        <div class="d-flex align-items-center">
                            {{-- Utilisation de getMainPhotoUrlAttribute ici aussi --}}
                            <img src="{{ $echange->getMainPhotoUrlAttribute() }}" alt="{{ $echange->name }}" class="img-thumbnail me-3" style="width: 80px; height: 80px; object-fit: cover;">
                            <div>
                                <h6 class="mb-0">{{ $echange->name }}</h6>
                                <p class="small text-muted mb-0">{{ Str::limit($echange->description, 50) }}</p>
                            </div>
                        </div>
                        <input type="hidden" name="echange_cible_id" value="{{ $echange->id }}">
                        <input type="hidden" name="receveur_id" value="{{ $echange->user_id }}">
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label for="propose_type" class="form-label fw-bold">Votre proposition d'échange:</label>
                        <select class="form-select" id="propose_type" name="propose_type" required>
                            <option value="">Sélectionnez une option</option>
                            <option value="my_listed_item">Un de mes articles listés</option>
                            <option value="new_item">Un article non listé / à décrire</option>
                        </select>
                    </div>

                    <div id="my_listed_item_section" style="display: none;">
                        <div class="mb-3">
                            <label for="echange_propose_id" class="form-label">Choisissez un de vos articles:</label>
                            <select class="form-select" id="echange_propose_id" name="echange_propose_id">
                                <option value="">-- Sélectionnez un article --</option>
                                @foreach(Auth::user()->echanges as $myEchange)
                                    <option value="{{ $myEchange->id }}">{{ $myEchange->name }}</option>
                                @endforeach
                            </select>
                            @error('echange_propose_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div id="new_item_section" style="display: none;">
                        <div class="mb-3">
                            <label for="description_propose_hors_bdd" class="form-label">Décrivez l'article que vous proposez:</label>
                            <textarea class="form-control" id="description_propose_hors_bdd" name="description_propose_hors_bdd" rows="3"></textarea>
                            @error('description_propose_hors_bdd')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="photos_propose_hors_bdd" class="form-label">Ajoutez des photos de votre article (max 3):</label>
                            <input type="file" class="form-control" id="photos_propose_hors_bdd" name="photos_propose_hors_bdd[]" multiple accept="image/*">
                            @error('photos_propose_hors_bdd.*')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message d'accompagnement (facultatif):</label>
                        <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Envoyer la proposition</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODALE POUR FAIRE UNE DEMANDE DE RÉSERVATION --}}
<div class="modal fade" id="requestReservationModal" tabindex="-1" aria-labelledby="requestReservationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="requestReservationModalLabel">Demander la réservation de "{{ $echange->name }}"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('reservation.request', $echange->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Vous êtes sur le point de demander la réservation de l'article **"{{ $echange->name }}"**.</p>
                    <p>Le propriétaire ({{ $echange->user->name ?? 'le propriétaire' }}) recevra votre demande et pourra l'accepter ou la refuser. Si elle est acceptée, une réservation sera confirmée.</p>
                    <div class="mb-3">
                        <label for="reservation_message" class="form-label">Message au propriétaire (facultatif):</label>
                        <textarea class="form-control" id="reservation_message" name="message" rows="3" placeholder="Ex: Je suis très intéressé par cet article, je peux venir le récupérer demain."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Envoyer la demande de réservation</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <footer class="site-footer">
        <div class="container">
            <div class="row text-center text-lg-start align-items-center">
                <div class="col-lg-4 mb-3 mb-lg-0">
                    <div class="logo">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('assets/images/okazcoin-logo-white.png') }}" alt="Logo Okazcoin">
                        </a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="left-text-content">
                        <p>© {{ date('Y') }} L'okazcoin - Tous droits réservés</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/jquery-2.1.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Auto-fermeture des alertes success/error après 8 secondes -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toutes les alertes Bootstrap (success, danger, info, etc.)
    document.querySelectorAll('.alert').forEach(function (alert) {
        // Ne pas fermer les alertes avec bouton close manuel
        if (alert.querySelector('.btn-close')) return;

        // Ajoute le bouton close si pas déjà présent
        if (!alert.querySelector('.btn-close')) {
            alert.classList.add('position-relative', 'pe-5');
            alert.insertAdjacentHTML('beforeend', `
                <button type="button" class="btn-close position-absolute top-50 end-0 translate-middle-y me-3" 
                        data-bs-dismiss="alert" aria-label="Fermer"></button>
            `);
        }

        // Fermeture automatique après 8 secondes (8000 ms)
        setTimeout(function () {
            if (alert && alert.parentNode) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 8000);
    });
});
setTimeout(function () {
    alert.style.transition = 'opacity 0.5s';
    alert.style.opacity = '0';
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(alert).close(), 500);
}, 7500);
</script>
    
@php
    use Whitecube\LaravelCookieConsent\Facades\Cookies;
    
@endphp

@if(Cookies::hasConsentFor('analytics')) {{-- Utilisez la façade 'Cookies' et 'hasConsentFor' --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-XXXXX-Y"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-XXXXX-Y');
    </script>
@endif

{{-- Pour les cookies marketing --}}
@if(Cookies::hasConsentFor('marketing'))
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', 'YOUR_PIXEL_ID');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=YOUR_PIXEL_ID&ev=PageView&noscript=1"
    /></noscript>
@endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/js/accordions.js') }}"></script>
    <script src="{{ asset('assets/js/datepicker.js') }}"></script>
    <script src="{{ asset('assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ asset('assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/js/imgfix.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick.js') }}"></script>
    <script src="{{ asset('assets/js/lightbox.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/gh/BlackrockDigital/startbootstrap-sb-admin-2@master/js/sb-admin-2.min.js"></script>

    <script>
        function initMap() {
            const defaultLocation = { lat: 48.8566, lng: 2.3522 };
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 12,
                center: defaultLocation,
                mapTypeControl: true,
                streetViewControl: true,
                fullscreenControl: true,
            });
            
            new google.maps.Marker({
                position: defaultLocation,
                map: map,
                title: "Localisation par défaut",
            });
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        };
                        
                        map.setCenter(userLocation);
                        new google.maps.Marker({
                            position: userLocation,
                            map: map,
                            title: "Votre position",
                            icon: {
                                url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
                            }
                        });
                    },
                    () => {
                        console.log("La géolocalisation a échoué");
                    }
                );
            }
        }
            document.addEventListener('DOMContentLoaded', function () {
        const proposeTypeSelect = document.getElementById('propose_type');
        const myListedItemSection = document.getElementById('my_listed_item_section');
        const newItemSection = document.getElementById('new_item_section');
        const echangeProposeIdSelect = document.getElementById('echange_propose_id');
        const descriptionProposeHorsBddTextarea = document.getElementById('description_propose_hors_bdd');
        const photosProposeHorsBddInput = document.getElementById('photos_propose_hors_bdd');

        function toggleProposeSections() {
            if (proposeTypeSelect.value === 'my_listed_item') {
                myListedItemSection.style.display = 'block';
                newItemSection.style.display = 'none';
                echangeProposeIdSelect.setAttribute('required', 'required'); // Rendez le select requis
                descriptionProposeHorsBddTextarea.removeAttribute('required'); // Non requis
                photosProposeHorsBddInput.removeAttribute('required'); // Non requis
            } else if (proposeTypeSelect.value === 'new_item') {
                myListedItemSection.style.display = 'none';
                newItemSection.style.display = 'block';
                echangeProposeIdSelect.removeAttribute('required'); // Non requis
                descriptionProposeHorsBddTextarea.setAttribute('required', 'required'); // Rendez la description requise
                // Photos sont facultatives, donc pas de 'required'
            } else {
                myListedItemSection.style.display = 'none';
                newItemSection.style.display = 'none';
                echangeProposeIdSelect.removeAttribute('required');
                descriptionProposeHorsBddTextarea.removeAttribute('required');
                photosProposeHorsBddInput.removeAttribute('required');
            }
        }

        proposeTypeSelect.addEventListener('change', toggleProposeSections);
        // Appeler au chargement initial pour afficher la bonne section si une option est présélectionnée
        toggleProposeSections();
    });
    </script>

    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>