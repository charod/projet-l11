<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/font-awesome.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/templatemo-klassy-cafe.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/owl-carousel.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/lightbox.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <link href="<?php echo e(asset('vendor/fontawesome-free/css/all.min.css')); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/owl.carousel.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/owl.theme.default.min.css')); ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <link href="<?php echo e(asset('css/sb-admin-2.min.css')); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">

    <style>
     
        .product-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            height: 350px;
            /* Hauteur fixe pour un rendu uniforme */
            display: block;
            /* S'assure que le lien est un bloc pour la mise en page */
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
            transform: scale(1.1);
            /* Effet de zoom au survol */
        }

        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            /* La superposition couvre la moitié inférieure de la carte */
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0));
            opacity: 0;
            /* Superposition initialement invisible */
            transition: opacity 0.3s ease;
        }

        .product-card:hover .card-overlay {
            opacity: 1;
            /* Révèle la superposition au survol */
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
            color: #ffc107;
            /* Jaune pour un contraste optimal */
            margin-top: 0;
        }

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
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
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
            padding-bottom: 70px;
            /* Ajustez cette valeur si nécessaire */
        }

        .custom-arrow-icon {
            font-size: 2rem;
            /* Rend l'icône plus grosse */
            border: 2px solid rgb(186, 66, 66);
            /* Ajoute une bordure carrée */
            padding: 5px;
            /* Ajoute de l'espace autour de l'icône */
            border-radius: 5px;
            /* Ajoute des coins légèrement arrondis */
        }

        .back-arrow-link {
            color: rgb(242, 9, 9);
            /* S'assure que la flèche et le carré sont noirs */
            text-decoration: none;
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

        .owl-menu-item .item {
            margin: 10px;
        }
    </style>

</head>

<body>
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <header class="header-area header-sticky">

    </header>

    <div id="top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-content">
                        <div class="inner-content">
                            <h4>L'OkazDuCoin</h4>
                            <h6>Le Coin des bonnes Affaires</h6>
                            <div class="main-white-button scroll-to-section">
                                <a href="<?php echo e(route('articles.search')); ?>">Lancer une recherche</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="main-banner header-text">
                        <div class="Modern-Slider">
                            <?php
                                use App\Models\Article; // Assurez-vous d'importer Article
                                $urgentOrLatestArticles = Article::where('is_urgent', true)
                                    ->where('urgent_until', '>', now())
                                    ->whereNull('deleted_at') // Filtrer les articles non supprimés
                                    ->orderBy('created_at', 'desc')
                                    ->take(5)
                                    ->get();

                                if ($urgentOrLatestArticles->isEmpty()) {
                                    $urgentOrLatestArticles = Article::whereNull('deleted_at') // Filtrer les articles non supprimés
                                        ->orderBy('created_at', 'desc')
                                        ->take(5)
                                        ->get();
                                }
                            ?>

                            <?php $__empty_1 = true; $__currentLoopData = $urgentOrLatestArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="item">
                                    <div class="img-fill">
                                        <a href="<?php echo e(route('articles.show', $article->id)); ?>"> 
                                            <img src="<?php echo e($article->main_photo); ?>" class="product-image" style="height: 400px;" alt="<?php echo e($article->name); ?>">
                                            <div class="text-content">
                                                <h4><?php echo e($article->name); ?></h4>
                                                <h6><?php echo e($article->price); ?> €</h6>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="item">
                                    <div class="img-fill">
                                        <img src="<?php echo e(asset('assets/images/no-image-placeholder.jpg')); ?>" class="product-image" style="height: 400px;" alt="Aucun article en vedette">
                                        <div class="text-content">
                                            <h4>Aucun article en vedette</h4>
                                            <h6>Revenez plus tard !</h6>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <?php
            use App\Models\Category;
            use Illuminate\Support\Str; // Pour Str::limit et Str::slug

            $urgentArticles = Article::where('is_urgent', true)
                ->where('urgent_until', '>', now())
                ->whereNull('deleted_at') // Filtrer les articles non supprimés
                ->orderBy('updated_at', 'desc')
                ->take(6)
                ->get();
        ?>

        <?php if($urgentArticles->isNotEmpty()): ?>
            <section class="section" id="urgent-articles-section">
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
                            <?php $__currentLoopData = $urgentArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="item">
                                    <a href="<?php echo e(route('articles.show', $article->id)); ?>" class="product-card">
                                        <div class="card-image-wrapper">
                                            <img src="<?php echo e($article->main_photo); ?>" class="product-image" alt="<?php echo e($article->name); ?>">
                                        </div>
                                        <div class="card-overlay-content">
                                            <h4 class="product-title"><?php echo e($article->name); ?></h4>
                                            <p class="product-description"><?php echo e(Str::limit($article->description, 100)); ?></p>
                                            <h6 class="product-price"><?php echo e($article->price); ?> €</h6>
                                        </div>

                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        
        <section class="section" id="latest-articles-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="section-heading">
                            <h6>Derniers Articles</h6>
                            <h2>Découvrez les bonnes affaires les plus récentes !</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="menu-item-carousel">
                <div class="col-lg-12">
                    <div class="owl-menu-item owl-carousel">
                        <?php
                            $latestArticles = Article::whereNull('deleted_at')->latest()->take(9)->get();
                        ?>
                        <?php $__empty_1 = true; $__currentLoopData = $latestArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="item">
                                <a href="<?php echo e(route('articles.show', $article->id)); ?>" class="product-card">
                                    <div class="card-image-wrapper">
                                        <img src="<?php echo e($article->main_photo); ?>" class="product-image" alt="<?php echo e($article->name); ?>">
                                    </div>
                                    <div class="card-overlay-content">
                                        <h4 class="product-title"><?php echo e($article->name); ?></h4>
                                        <p class="product-description"><?php echo e(Str::limit($article->description, 100)); ?></p>
                                        <h6 class="product-price"><?php echo e($article->price); ?> €</h6>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="item">
                                <a href="#" class="product-card">
                                    <div class="card-image-wrapper">
                                        <img src="<?php echo e(asset('assets/images/no-image-placeholder.jpg')); ?>" class="product-image" alt="Aucun article récent">
                                    </div>
                                    <div class="card-overlay-content">
                                        <h4 class="product-title">Aucun article pour le moment</h4>
                                        <p class="product-description">Revenez bientôt, de nouvelles annonces arrivent !</p>
                                    </div>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        
        <?php
            // Pré-charger les articles non supprimés pour chaque catégorie
            $categories = Category::with(['articles' => function($query) {
                $query->whereNull('deleted_at')->latest();
            }])->get();
        ?>

        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($category->articles->count() > 0): ?>
                <section class="section" id="category-<?php echo e(Str::slug($category->name)); ?>">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="section-heading">
                                    <h6><a href="<?php echo e(route('articles.index', ['category_id' => $category->id])); ?>"><?php echo e($category->name); ?></a></h6>
                                    <h2>Découvrez nos articles dans la catégorie <?php echo e($category->name); ?> !</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="menu-item-carousel">
                        <div class="col-lg-12">
                            <div class="owl-menu-item owl-carousel">
                                <?php $__currentLoopData = $category->articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="item">
                                        <a href="<?php echo e(route('articles.show', $article->id)); ?>" class="product-card">
                                            <div class="card-image-wrapper">
                                                <img src="<?php echo e($article->main_photo); ?>" class="product-image" alt="<?php echo e($article->name); ?>">
                                            </div>
                                            <div class="card-overlay-content">
                                                <h4 class="product-title"><?php echo e($article->name); ?></h4>
                                                <p class="product-description"><?php echo e(Str::limit($article->description, 100)); ?></p>
                                                <h6 class="product-price"><?php echo e($article->price); ?> €</h6>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <nav class="fixed-bottom-nav">
            <div class="nav-item">
                <a href="<?php echo e(route('articles.index')); ?>" class="nav-link">
                    <i class="fas fa-home icon"></i>
                    <span>Accueil</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?php echo e(route('favorites.index')); ?>" class="nav-link">
                    <i class="fas fa-heart icon"></i>
                    <span>Favoris</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?php echo e(route('echanges.index')); ?>" class="nav-link">
                    <i class="fas fa-exchange-alt icon"></i>
                    <span>Troc</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?php echo e(route('articles.create-selection')); ?>" class="nav-link">
                    <i class="fas fa-plus-circle icon"></i>
                    <span>Ajouter</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?php echo e(route('messages.index')); ?>" class="nav-link">
                    <i class="bi bi-chat-dots-fill icon"></i>
                    <span>Messages</span>
                </a>
            </div>
            <div class="nav-item">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('users.show', Auth::user()->id)); ?>" class="nav-link">
                        <img class="img-profile rounded-circle" src="<?php echo e(Auth::user()->profile_photo_url ?? asset('img/undraw_profile.svg')); ?>" alt="Photo de profil" style="width: 30px; height: 30px;">
                        <span>Mon compte</span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="nav-link">
                        <i class="fas fa-user-circle icon"></i>
                        <span>Connexion</span>
                    </a>
                <?php endif; ?>
            </div>
        </nav>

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
                            <a href="#" alt="Logo Okazcoin blanc"></a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-xs-12">
                        <div class="left-text-content">
                            <p>© Copyright Okazcoin. <br>Design: TemplateMo</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <script src="<?php echo e(asset('assets/js/jquery-2.1.0.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/popper.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/bootstrap.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/owl-carousel.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/accordions.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/datepicker.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/scrollreveal.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/waypoints.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/jquery.counterup.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/imgfix.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/slick.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/lightbox.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/isotope.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/custom.js')); ?>"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="assets/js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script src="<?php echo e(asset('assets/js/owl.carousel.min.js')); ?>"></script>
        <script src="assets/js/jquery.easing.min.js"></script>

        <script src="assets/js/sb-admin-2.min.js"></script>
        <script>
            $(document).ready(function() {
                $(".owl-menu-item").owlCarousel({
                    loop: true,
                    margin: 30,
                    nav: true,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 3000,
                    autoplayHoverPause: true,
                    responsive: {
                        0: {
                            items: 3 // Mobile : 3 articles
                        },
                        768: {
                            items: 5 // Tablette : 5 articles
                        },
                        1200: {
                            items: 7 // PC : 7 articles
                        }
                    }
                });

                // Animation de filtrage (si utilisée ailleurs)
                var selectedClass = "";
                $("p").click(function() {
                    selectedClass = $(this).attr("data-rel");
                    $("#portfolio").fadeTo(50, 0.1);
                    $("#portfolio div").not("." + selectedClass).fadeOut();
                    setTimeout(function() {
                        $("." + selectedClass).fadeIn();
                        $("#portfolio").fadeTo(50, 1);
                    }, 500);
                });
            });
        </script>

</body>

</html><?php /**PATH C:\xampp\projet-l11\resources\views/welcome.blade.php ENDPATH**/ ?>