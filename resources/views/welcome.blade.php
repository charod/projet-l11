<!DOCTYPE html>
<html lang="en">

  <head>
<style>
/* -- Styles pour les cartes de produits -- */

.product-card {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    height: 350px; /* Hauteur fixe pour un rendu uniforme */
    display: block; /* S'assure que le lien est un bloc pour la mise en page */
    transition: box-shadow 0.3s ease;
}

.product-card:hover {
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card:hover .product-image {
    transform: scale(1.1); /* Effet de zoom au survol */
}

.card-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 50%; /* La superposition couvre la moitié inférieure de la carte */
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0));
    opacity: 0; /* Superposition initialement invisible */
    transition: opacity 0.3s ease;
}

.product-card:hover .card-overlay {
    opacity: 1; /* Révèle la superposition au survol */
}

/* -- Ajustements pour le texte sur l'image -- */

.product-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.product-price {
    font-size: 1.5rem;
    font-weight: bold;
    color: #ffc107; /* Jaune pour un contraste optimal */
    margin-top: 0;
}

/* -- Bouton "Voir plus" -- */

.main-button-styled {
    background-color: #007bff;
    border-color: #007bff;
    color: #fff;
    font-weight: 600;
    padding: 12px 30px;
    border-radius: 30px;
    transition: background-color 0.2s, transform 0.2s;
}

.main-button-styled:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}
</style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
     <meta name="csrf-token" content="{{ csrf_token() }}">
   
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-klassy-cafe.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl-carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lightbox.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css"> 
<!-- Custom fonts for this template -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<!-- Ajouter Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">

    </head>
    
    <body>
    
    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <!-- ***** Preloader End ***** -->
    
    
    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav d-flex justify-content-between align-items-center">
                    <a href="{{ url('/') }}" class="logo">
                        <img src="{{ asset('assets/images/okazcoin-logo.png') }}" alt="Logo Okazcoin">
                    </a>

                    <ul class="nav d-flex align-items-center">
                        <li class="scroll-to-section"><a href="#top" class="active">Nouveautés</a></li>
                        <li class="scroll-to-section"><a href="{{ route('articles.search') }}">Recherche</a></li>
                        <li class="submenu">
                            <a href="javascript:;">En Vente</a>
                            <ul>
                                <li><a href="{{route('favorites.index')}}">Mes favoris</a></li>
                                <li><a href="{{route('articles.index')}}">Mes Articles</a></li>
                                <li><a href="{{route('articles.create')}}">Ajouter</a></li>
                                <li><a href="{{route('articles.salesInProgress')}}">Ventes en cours</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:;">En Troc</a>
                            <ul>
                                <li><a href="{{route('favorites.index')}}">Mes favoris</a></li>
                                <li><a href="{{route('echanges.index')}}">Mes Articles</a></li>
                                <li><a href="{{route('echanges.create')}}">Ajouter</a></li>
                            </ul>
                        </li>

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
                                        $route= '#'; // Valeur par défaut
                                        $icon = 'fas fa-info-circle text-white'; // Icône par défaut
                                        $message = 'Nouvelle notification'; // Message par défaut
                                      if ($notification->type === 'App\Notifications\MessageSentNotification') {
                    $route = route('messages.conversation', $notification->data['message_id']);
                    $icon = 'fas fa-envelope text-white';
                    $message = 'Nouveau message de ' . ($notification->data['sender_name'] ?? 'Inconnu');
                } elseif ($notification->type === 'App\Notifications\NewDisputeNotification') {
                    $route = route('disputes.show', $notification->data['dispute_id']);
                    $icon = 'fas fa-exclamation-triangle text-white';
                    $message = 'Nouveau litige créé';
                } elseif ($notification->type === 'App\Notifications\DisputeResolvedNotification') {
                    $route = route('disputes.show', $notification->data['dispute_id']);
                    $icon = 'fas fa-check-circle text-white';
                    $message = 'Litige résolu';
                }
                                    @endphp
                                      <a class="dropdown-item d-flex align-items-center" href="{{ $route }}">
                <div class="mr-3">
                    <div class="icon-circle bg-primary">
                        <i class="{{ $icon }}"></i>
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

                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">Bonjour {{ auth()->user()->name }}</span>
                                    <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}" alt="Photo de profil " style="width: 30px; height: 30px;">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="{{ route('users.show', Auth::user()->id) }}">
                                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Mon compte
                                    </a>
                                    <a class="dropdown-item" href="{{ route('wallet.index') }}">
                                        <i class="bi bi-cash-coin me-2 fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Portemonnaie
                                    </a>
                                    <a class="dropdown-item" href="{{ route('messages.conversation') }}">
                                        <i class="bi bi-chat-dots fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Mes Messages
                                    </a>
                                    <a class="dropdown-item" href="{{ route('user.purchases') }}">
                                        <i class="bi bi-bag-check-fill me-2 fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Mes Achats
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-gear-fill me-2 fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Administration
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.reports.index') }}">
                                            <i class="bi bi-bag-check-fill me-2 fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Les signalements
                                        </a>
                                    @endif
                                    <a class="dropdown-item" href="{{ route('user.sold.items') }}">
                                        <i class="bi bi-tags-fill me-2 fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Mes Ventes
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Déconnexion
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @else
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="authDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">Connexion</span>
                                    <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}" style="width: 30px; height: 30px;">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="authDropdown">
                                    <a class="dropdown-item" href="{{ route('login') }}">
                                        <i class="fas fa-sign-in-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Se connecter
                                    </a>
                                    <a class="dropdown-item" href="{{ route('register') }}">
                                        <i class="fas fa-user-plus fa-sm fa-fw mr-2 text-gray-400"></i>
                                        S'inscrire
                                    </a>
                                </div>
                            </li>
                        @endauth
                    </ul>

                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
    <!-- ***** Header Area End ***** -->

    <!-- ***** Main Banner Area Start ***** -->
<div id="top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <div class="left-content">
                    <div class="inner-content">
                        <h4>L'OkazDuCoin</h4>
                        <h6>Le Coin des bonnes Affaires</h6>
                        <div class="main-white-button scroll-to-section">
                            <a href="{{ route('articles.search') }}">Lancer une recherche</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="main-banner header-text">
                    <div class="Modern-Slider">
                        {{-- Récupération directe des articles dans la vue --}}
                        @php
                            $urgentOrLatestArticles = App\Models\Article::where('is_urgent', true)
                                ->where('urgent_until', '>', now())
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();
                        
                            if ($urgentOrLatestArticles->isEmpty()) {
                                $urgentOrLatestArticles = App\Models\Article::orderBy('created_at', 'desc')
                                    ->take(5)
                                    ->get();
                            }
                        @endphp

                        @forelse ($urgentOrLatestArticles as $article)
                            <div class="item">
                                <div class="img-fill">
                                      <img src="{{ $article->main_photo }}" class="card-img-top object-fit-cover" style="height: 400px;" alt="{{ $article->name }}">
                                    <div class="text-content">
                                        <h4>{{ $article->name }}</h4>
                                        <h6>{{ $article->price }} €</h6>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="item">
                                <div class="img-fill">
                                   <img src="{{ $article->main_photo }}" class="card-img-top object-fit-cover" alt="{{ $article->name }}">
                                    <div class="text-content">
                                        <h4>Aucun article en vedette</h4>
                                        <h6>Revenez plus tard !</h6>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- ***** Fin Annonce en tête***** -->

    <!-- ***** Contenu du Site ***** -->
    <section class="Contenu" id="Contenu">
      
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">@yield('page-title', '')</h1>
                    </div>

                    <!-- Main Content -->
                    <main>
                        @yield('content')
                    </main>

                </div>
                <!-- /.container-fluid -->

    </section>
    <!-- ***** Fin  Contenu du Site***** -->

    <!-- ***** MFin Offre du jour ***** -->

    <!-- ***** Chefs Area Starts ***** -->
    
    <!-- ***** Chefs Area Ends ***** -->

    <!-- ***** Reservation Us Area Starts ***** -->

    <!-- ***** Défilé des Offres du jour***** -->
   <section class="section" id="menu">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="section-heading">
                    <h6>Articles Urgents</h6>
                    <h2>Ne manquez pas ces bonnes affaires !</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="menu-item-carousel">
        <div class="col-lg-12">
            <div class="owl-menu-item owl-carousel">
                {{-- Récupération des articles urgents directement dans la vue --}}
                @php
                    use App\Models\Article;
                    
                    $urgentArticles = Article::where('is_urgent', true)
                                             ->where('urgent_until', '>', now())
                                             ->orderBy('updated_at', 'desc')
                                             ->take(6)
                                             ->get();
                @endphp

                @forelse ($urgentArticles as $article)
                    <div class="item">
                        {{-- L'ensemble de la carte est maintenant un lien --}}
                        <a href="{{ route('articles.show', $article->id) }}" class="card-link">
                            <div class='card'>
                                {{-- L'image de l'article avec sa propre div --}}
                               <div class="card-image-wrapper">
    <img src="{{ $article->main_photo }}" class="card-img-top" alt="{{ $article->name }}" style="height: 170px; width: 100%; object-fit: cover;">
  <p class='description'>{{ Str::limit($article->description, 100) }}</p>
</div>
                                
                                {{-- Les informations de l'article --}}
                               
                                    <div class="price"><h6>{{ $article->price }} €</h6></div>
                                    <h1 class='card-title-overlay' style="position: absolute; bottom: 0; left: 0; width: 100%; background: rgba(0, 0, 0, 0.5); color: white; padding: 10px; font-size: 1.2rem; text-align: center;">
        {{ $article->name }}
    </h1>
                                    
                                
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="item">
                        <a href="#" class="card-link">
                            <div class='card'>
                                <div class="card-image-wrapper">
                                    <img src="{{ asset('assets/images/no-image-placeholder.jpg') }}" class="card-img-top" alt="Aucun article urgent" style="height: 170px; object-fit: cover;">
                                </div>
                                <div class='info'>
                                    <div class="price"><h6>N/A</h6></div>
                                    <h1 class='title'>Aucun article urgent</h1>
                                    <p class='description'>Il n'y a pas d'articles urgents pour le moment. Revenez plus tard !</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
    <!-- ***** Reservation Area Ends ***** -->

    <!-- Section Annonce Sponsorisé -->
    <section class="section" id="offers">
          @php
                    $latestArticles = Article::latest()->take(9)->get();
                @endphp
        <div class="container">
            <div class="row">
                <div class="col-lg-4 offset-lg-4 text-center">
                    <div class="section-heading">
                        <h6>L'okaz de la semaine</h6>
                        <h2>Les Meilleurs Offres</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="row" id="tabs">
                        <div class="col-lg-12">
                            <div class="heading-tabs">
                                <div class="row">
                                    <div class="col-lg-6 offset-lg-3">
                                        <ul>
                                          <li><a href='#tabs-1'><img src="assets/images/tab-icon-01.png" alt="">Vendre mon article</a></li>
                                          <li><a href='#tabs-2'><img src="assets/images/tab-icon-02.png" alt="">Echanger mon article</a></a></li>
                                          <li><a href='#tabs-3'><img src="assets/images/tab-icon-03.png" alt="">Favoris</a></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                           <section class="section" id="offers">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 offset-lg-4 text-center">
                <div class="section-heading">
                    <h6>L'okaz de la semaine</h6>
                    <h2>Les Meilleurs Offres</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="row" id="tabs">
                    <div class="col-lg-12">
                        <div class="heading-tabs">
                            <div class="row">
                                <div class="col-lg-6 offset-lg-3">
                                    <ul>
                                        <li><a href='#tabs-1' class="active"><img src="assets/images/tab-icon-01.png" alt="">Vendre mon article</a></li>
                                        <li><a href='#tabs-2'><img src="assets/images/tab-icon-02.png" alt="">Echanger mon article</a></li>
                                        <li><a href='#tabs-3'><img src="assets/images/tab-icon-03.png" alt="">Favoris</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

   <div class="col-lg-12">
    <section class='tabs-content'>
        <article id='tabs-1'>
            <div class="row custom-grid-container">
   {{-- Récupération des articles, idéalement dans le contrôleur. --}}
                @php
                   
                    $latestArticles = Article::latest()->take(9)->get();
                @endphp
         @forelse ($latestArticles as $article)
                    {{-- Colonne pour chaque article --}}
                    <div class="col-lg-4 col-md-6 mb-4">
                        <a href="{{ route('articles.show', $article->id) }}" class="card product-card h-100 shadow-sm border-0 text-white text-decoration-none">
                            {{-- L'image remplit toute la carte --}}
                         <img src="{{ $article->main_photo }}" class="product-image" alt="{{ $article->name }}">

                            {{-- Contenu superposé --}}
                            <div class="card-overlay d-flex flex-column justify-content-end p-4">
                                {{-- Titre de l'article --}}
                                <h5 class="card-title product-title">{{ $article->name }}</h5>
                                
                                {{-- Prix de l'article --}}
                                <div class="price">
                                    <h6 class="product-price">{{ $article->price }} €</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Aucun article à afficher.</p>
                    </div>
                @endforelse

            </div>
            
            {{-- Bouton "Voir plus" centré --}}
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <a href="{{ route('articles.index') }}" class="btn btn-primary main-button-styled">Voir plus d'articles</a>
                </div>
            </div>
        </article>
    </section>
</div>
                </div>
            </div>
        </div>
    </div>
</section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Chefs Area Ends ***** --> 
    
    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-xs-12">
                    <div class="right-text-content">
                            <ul class="social-icons">
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                            </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="logo">
                        <a href="index.html"><img src="assets/images/white-logo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-4 col-xs-12">
                    <div class="left-text-content">
                        <p>© Copyright Klassy Cafe Co.
                        
                        <br>Design: TemplateMo</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/jquery-2.1.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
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
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>

<script src="assets/js/jquery.easing.min.js"></script>

<script src="assets/js/sb-admin-2.min.js"></script>
    <script>

        $(function() {
            var selectedClass = "";
            $("p").click(function(){
            selectedClass = $(this).attr("data-rel");
            $("#portfolio").fadeTo(50, 0.1);
                $("#portfolio div").not("."+selectedClass).fadeOut();
            setTimeout(function() {
              $("."+selectedClass).fadeIn();
              $("#portfolio").fadeTo(50, 1);
            }, 500);
                
            });
        });

    </script>
  </body>
</html>