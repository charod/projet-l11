<!DOCTYPE html>
<html lang="fr">
<head>
   
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">

    <title>@yield('title', 'L\'okazcoin - Le coin des bonnes affaires')</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-klassy-cafe.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl-carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lightbox.css') }}">

    @stack('styles')
</head>

<body>
    <!-- ***** Preloader Start ***** -->
  
    <!-- ***** Preloader End ***** -->

    <!-- Header -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- Logo -->
                        <a href="{{ url('/') }}" class="logo">
                            <img src="{{ asset('assets/images/okazcoin-logo.png') }}" alt="Logo Okazcoin">
                        </a>

                        <!-- Menu -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="#top" class="active">Nouveautés</a></li>
                            <li class="scroll-to-section"><a href="#about">Recherche</a></li>
                           
                            <li class="submenu">
                                <a href="javascript:;">Articles</a>
                                <ul>
                                    <li><a href="#">Mes sauvegardes</a></li>
                                    <li><a href="#">Mes favoris</a></li>
                                    <li><a href="#">Mes Articles</a></li>
                                    <li><a href="#">Ajouter</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:;">Connexion</a>
                                <ul>
                                    <li><a href="#">Se connecter</a></li>
                                    <li><a href="#">S'inscrire</a></li>
                                </ul>
                            </li>
                        </ul>        
                        
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- ***** Main Banner Area Start ***** -->
    <div id="top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-content">
                        <div class="inner-content">
                            <h4>L'okazcoin</h4>
                            <h6>Le Coin des bonnes Affaires</h6>
                            <div class="main-white-button scroll-to-section">
                                <a href="#reservation">Lancer une recherche</a>
                            </div>
                        </div>
                    </div>
                </div>
     
            </div>
        </div>
    </div>
    <!-- ***** Fin Annonce en tête***** -->

    <!-- Contenu principal -->
    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row">
           
                <div class="col-lg-4">
                    <div class="logo">
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/images/okazcoin-logo-white.png') }}" alt="Logo Okazcoin" style="max-height: 40px;"></a>
                    </div>
                </div>
                <div class="col-lg-4 col-xs-12">
                    <div class="left-text-content">
                        <p>&copy; {{ date('Y') }} L'okazcoin - Tous droits réservés</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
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

    @stack('scripts')
    
</body>
</html>