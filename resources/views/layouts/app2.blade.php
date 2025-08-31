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

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Library Styles -->
    <link href="{{ asset('assets/css/owl-carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/lightbox.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" rel="stylesheet">

    <!-- Custom Styles -->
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
    </style>

    <title>@yield('title', 'L\'okazcoin - Le coin des bonnes affaires')</title>

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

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
                                    <li><a href="{{ route('favorites.index') }}">Mes favoris</a></li>
                                    <li><a href="{{ route('articles.index') }}">Mes Articles</a></li>
                                    <li><a href="{{ route('articles.create') }}">Ajouter</a></li>
                                    <li><a href="{{ route('articles.salesInProgress') }}">Ventes en cours</a></li>
                                </ul>
                            </li>
                            
                            <li class="submenu">
                                <a href="javascript:;">En Troc</a>
                                <ul>
                                    <li><a href="{{ route('favorites.index') }}">Mes favoris</a></li>
                                    <li><a href="{{ route('echanges.index') }}">Mes Articles</a></li>
                                    <li><a href="{{ route('echanges.create') }}">Ajouter</a></li>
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
                                            $route = '#';
                                            $icon = 'fas fa-info-circle text-white';
                                            $message = 'Nouvelle notification';
                                            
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
                                    <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}" alt="Photo de profil" style="width: 30px; height: 30px;">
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

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/jquery-2.1.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <!-- Plugin Scripts -->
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

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <!-- Custom Scripts -->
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
    </script>

    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>