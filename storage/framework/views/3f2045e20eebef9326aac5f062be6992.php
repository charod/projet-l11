<!DOCTYPE html>
<html lang="fr">

<head>
        <?php echo Whitecube\LaravelCookieConsent\Facades\Cookies::renderScripts(); ?> 
  <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<meta name="description" content="L'OkazDuCoin - Le coin des bonnes affaires, ventes, échanges et dons près de chez vous.">
<meta name="author" content="">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php
    $defaultTitle = "L'OkazDuCoin";
    $defaultDescription = "L'OkazDuCoin - Le coin des bonnes affaires, ventes, échanges et dons près de chez vous.";
    $defaultImage = url('assets/images/1.png');

    $metaTitle = trim($__env->yieldContent('meta_title')) ?: $defaultTitle;
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: $defaultDescription;
    $metaImage = trim($__env->yieldContent('meta_image')) ?: $defaultImage;
    $metaUrl = trim($__env->yieldContent('meta_url')) ?: url()->current();
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<meta name="description" content="<?php echo e($metaDescription); ?>">
<meta name="author" content="">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

<title><?php echo e($metaTitle); ?></title>

<link rel="icon" type="image/png" sizes="32x32" href="<?php echo e($defaultImage); ?>">
<link rel="shortcut icon" href="<?php echo e($defaultImage); ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo e($defaultImage); ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="L'OkazDuCoin">
<meta property="og:title" content="<?php echo e($metaTitle); ?>">
<meta property="og:description" content="<?php echo e($metaDescription); ?>">
<meta property="og:url" content="<?php echo e($metaUrl); ?>">
<meta property="og:image" content="<?php echo e($metaImage); ?>">
<meta property="og:image:secure_url" content="<?php echo e($metaImage); ?>">
<meta property="og:image:alt" content="<?php echo e($metaTitle); ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($metaTitle); ?>">
<meta name="twitter:description" content="<?php echo e($metaDescription); ?>">
<meta name="twitter:image" content="<?php echo e($metaImage); ?>">
<meta name="twitter:image:alt" content="<?php echo e($metaTitle); ?>">


    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/fontawesome-free/css/all.min.css')); ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link href="<?php echo e(asset('assets/css/owl-carousel.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/lightbox.css')); ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <link href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" rel="stylesheet">

    <link href="<?php echo e(asset('assets/css/font-awesome.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/templatemo-klassy-cafe.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/sb-admin-2.min.css')); ?>" rel="stylesheet">

<style>
    /* --- VARIABLES DE RAPPEL --- */
    :root {
        --primary-indigo: #4f46e5;
        --secondary-emerald: #10b981;
        --deep-indigo: #1e1b4b;
        --light-bg: #ffffff;
    }

    /* Conteneur principal (Barre de Navigation Basse) */
    .fixed-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 75px;
        z-index: 1040;
        background-color: var(--light-bg) !important;
        box-shadow: 0 -2px 10px rgba(79, 70, 229, 0.1); /* Ombre légère teintée indigo */
        border-top: 1px solid #f1f5f9;
    }

    .nav-item {
        flex: 1;
        text-align: center;
    }

    /* Liens et Icônes en Indigo */
    .fixed-bottom-nav .nav-link,
    .fixed-bottom-nav .nav-link i {
        color: var(--deep-indigo) !important; /* Bleu nuit pour la lisibilité */
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.2s ease;
    }

    /* État actif ou survolé */
    .fixed-bottom-nav .nav-link:hover,
    .fixed-bottom-nav .nav-link.active {
        color: var(--primary-indigo) !important;
        transform: translateY(-2px);
    }

    .nav-label {
        font-size: 0.7rem;
        font-weight: 600;
        display: block;
        margin-top: 2px;
    }

    /* Bouton Vendre Spécifique (Maintenant en Émeraude pour le succès) */
    .publish-circle {
        width: 50px; /* Légèrement plus grand pour le confort tactile */
        height: 50px;
        background-color: var(--secondary-emerald) !important;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: -25px;
        border: 4px solid white;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .publish-circle i {
        color: white !important;
        font-size: 1.4rem;
    }

    .publish-circle:hover {
        transform: scale(1.1) rotate(90deg);
    }

    .publish-label {
        color: var(--secondary-emerald) !important;
        font-size: 0.7rem;
        font-weight: 700;
        display: block;
        margin-top: 4px;
    }

    /* Barre d'action produit (Spécifique à la page Show) */
    .action-bar-show {
        bottom: 75px !important;
        z-index: 1030;
        background-color: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px); /* Effet flou moderne */
        box-shadow: 0 -5px 15px rgba(79, 70, 229, 0.08);
        border-top: 1px solid rgba(79, 70, 229, 0.1);
    }

    /* Bordure active (Indigo au lieu de rouge) */
    .border-active {
        border: 2px solid var(--primary-indigo) !important;
    }

    body {
        padding-bottom: 160px; /* Laisse de l'espace pour les deux barres */
    }
    html, body {
    margin: 0;
    padding: 0;
}

#top {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

#top .container-fluid,
#top .row,
#top .col-lg-4,
#top .left-content,
#top .inner-content {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

#top .left-content {
    min-height: 220px; /* desktop */
    padding: 30px 20px !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
}
#top .left-content .inner-content {
    position: static !important;
    transform: none !important;
}
/* HERO MODERNE */
.hero-modern {
    width: 100%;
    padding: 40px 20px 30px;
    background: linear-gradient(135deg, #fb6356 0%, #f87171 100%);
    position: relative;
    overflow: hidden;
}
.hero-modern {
    border-radius: 0 0 30px 30px;
}
/* effet léger premium */
.hero-modern::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.15), transparent 40%);
}

/* contenu centré */
.hero-content {
    max-width: 600px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 2;
}

/* titre */
.hero-title {
    font-family: 'Dancing Script', cursive;
    font-size: 42px;
    color: white;
    margin-bottom: 8px;
    font-weight: 700;
}

/* sous titre */
.hero-subtitle {
    font-size: 14px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.85);
    margin: 0;
}
@media (max-width: 768px) {
    .hero-modern {
        padding: 30px 15px 25px;
    }

    .hero-title {
        font-size: 32px;
    }

    .hero-subtitle {
        font-size: 12px;
    }
}
/* Theme sombre */
:root {
    --bg-primary: #ffffff;
    --bg-secondary: #f8fafc;

    --text-primary: #0f172a;
    --text-secondary: #64748b;

    --card-bg: #ffffff;

    --border-color: #e2e8f0;

    --primary-indigo: #4f46e5;
}

[data-theme="dark"] {

    --bg-primary: #0f172a;
    --bg-secondary: #111827;

    --text-primary: #f8fafc;
    --text-secondary: #94a3b8;

    --card-bg: #1e293b;

    --border-color: #334155;

    --primary-indigo: #818cf8;
}

/* GLOBAL */

body {
    background: var(--bg-primary);
    color: var(--text-primary);
    transition:
        background 0.25s ease,
        color 0.25s ease;
}

.card {
    background: var(--card-bg);
    border-color: var(--border-color);
}

.text-muted {
    color: var(--text-secondary) !important;
}
* {
    transition:
        background-color .25s ease,
        color .25s ease,
        border-color .25s ease;
}
/* DARK MODE FIX GLOBAL */
[data-theme="dark"] body,
[data-theme="dark"] .main-content {
    background: var(--bg-primary) !important;
    color: var(--text-primary) !important;
}

[data-theme="dark"] .container,
[data-theme="dark"] .container-fluid {
    background: transparent !important;
}

/* Corrige les blocs blancs Bootstrap */
[data-theme="dark"] .bg-white,
[data-theme="dark"] .bg-light,
[data-theme="dark"] .site-footer,
[data-theme="dark"] footer {
    background: var(--bg-secondary) !important;
    color: var(--text-primary) !important;
}

/* Cards articles / partial_card */
[data-theme="dark"] .card,
[data-theme="dark"] .article-card,
[data-theme="dark"] .product-card,
[data-theme="dark"] .listing-card,
[data-theme="dark"] .partial-card {
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

/* Textes dans les cards */
[data-theme="dark"] .card *,
[data-theme="dark"] .article-card *,
[data-theme="dark"] .product-card *,
[data-theme="dark"] .listing-card * {
    color: inherit;
}

[data-theme="dark"] .text-dark,
[data-theme="dark"] .fw-bold,
[data-theme="dark"] h1,
[data-theme="dark"] h2,
[data-theme="dark"] h3,
[data-theme="dark"] h4,
[data-theme="dark"] h5,
[data-theme="dark"] h6 {
    color: var(--text-primary) !important;
}

[data-theme="dark"] .text-muted {
    color: var(--text-secondary) !important;
}

/* Images : ne pas appliquer de fond blanc autour */
[data-theme="dark"] img {
    background: transparent !important;
}

/* Footer bas */
[data-theme="dark"] .fixed-bottom-nav {
    background: #111827 !important;
    border-top-color: var(--border-color) !important;
}

[data-theme="dark"] .fixed-bottom-nav .nav-link {
    color: var(--text-secondary) !important;
}

[data-theme="dark"] .fixed-bottom-nav .nav-link.active {
    color: var(--primary-indigo) !important;
}
.bg-surface {
    background: var(--card-bg) !important;
}

.text-primary-theme {
    color: var(--text-primary) !important;
}

.border-theme {
    border-color: var(--border-color) !important;
}
</style>

    <title><?php echo $__env->yieldContent('title', 'L\'okazcoin - Le coin des bonnes affaires'); ?></title>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="d-flex flex-column min-vh-100">
<header class="navbar fixed-top bg-white shadow-sm border-bottom"
        style="z-index: 1030;">

    <div class="container px-2 px-md-4 py-2">

        <div class="d-flex align-items-center justify-content-between w-100">

            
            <div class="d-flex align-items-center">

                <button id="theme-toggle"
                        class="app-premium-icon-btn border-0">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>

            </div>

            
            <div class="flex-grow-1 text-center px-2">

                <a href="<?php echo e(url('/')); ?>"
                   class="text-decoration-none d-inline-flex align-items-center justify-content-center">

                    <span style="
                        font-size: 22px;
                        font-weight: 900;
                        letter-spacing: -1px;
                        background: linear-gradient(90deg, #ff6a00, #ff3c3c);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                    ">
                        L'OkazDuCoin
                    </span>

                </a>

            </div>

            
            <div class="d-flex align-items-center justify-content-end">

                <?php if(auth()->guard()->check()): ?>
                    <div class="dropdown">

                        <a class="nav-link p-0 position-relative"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            <i class="bi bi-bell-fill fs-4 text-dark"></i>

                            <?php if($notificationCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                                      style="
                                        font-size: 0.65rem;
                                        background-color: #ef4444;
                                      ">
                                    <?php echo e($notificationCount > 99 ? '99+' : $notificationCount); ?>

                                </span>
                            <?php endif; ?>

                        </a>

                        
                        <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0 mt-3"
                             style="
                                width: 340px;
                                max-height: 70vh;
                                overflow-y: auto;
                                background: var(--card-bg);
                             ">

                            <div class="dropdown-header text-white rounded-top-4 py-3 px-4"
                                 style="
                                    background: linear-gradient(
                                        135deg,
                                        var(--primary-indigo),
                                        #6366f1
                                    );
                                 ">

                                <h6 class="mb-0 fw-bold">
                                    Notifications
                                </h6>

                                <small class="opacity-75">
                                    <?php echo e($notificationCount); ?>

                                    non lue<?php echo e($notificationCount > 1 ? 's' : ''); ?>

                                </small>

                            </div>

                            <?php $__empty_1 = true; $__currentLoopData = $navbarNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                <?php
                                    $icon = 'bi bi-info-circle';
                                    $message = 'Nouvelle notification';
                                    $bgColor = 'background-color:#eef2ff;color:#4f46e5;';

                                    $data = $notification->data ?? [];

                                    if ($notification->type === 'App\Notifications\MessageReceived') {
                                        $icon = 'bi bi-chat-left-text';
                                        $message = 'De ' . ($data['sender_name'] ?? 'Inconnu');
                                    }
                                ?>

                                <a href="<?php echo e(route('notifications.read', $notification->id)); ?>"
                                   class="dropdown-item d-flex align-items-start gap-3 py-3 border-bottom">

                                    <div class="flex-shrink-0">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="
                                                width:40px;
                                                height:40px;
                                                <?php echo e($bgColor); ?>

                                             ">

                                            <i class="<?php echo e($icon); ?>"></i>

                                        </div>

                                    </div>

                                    <div class="flex-grow-1">

                                        <p class="mb-1 small fw-semibold"
                                           style="color:var(--text-primary);">

                                            <?php echo e($message); ?>


                                        </p>

                                        <small class="text-muted">
                                            <?php echo e($notification->created_at->diffForHumans()); ?>

                                        </small>

                                    </div>

                                </a>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <div class="dropdown-item text-center py-5 text-muted">

                                    <i class="bi bi-bell-slash fs-2 mb-2 d-block opacity-25"></i>

                                    <p class="mb-0 small">
                                        Aucune notification
                                    </p>

                                </div>

                            <?php endif; ?>

                            <a href="<?php echo e(route('notifications.index')); ?>"
                               class="dropdown-item text-center py-3 border-top fw-bold small"
                               style="
                                    color: var(--primary-indigo);
                                    background: var(--bg-secondary);
                               ">

                                Voir toutes les notifications

                            </a>

                        </div>

                    </div>
                <?php endif; ?>

                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>"
                       class="btn btn-outline-primary rounded-pill px-4">
                        Connexion
                    </a>
                <?php endif; ?>

            </div>

        </div>

    </div>

</header>

    <div id="top" class="hero-modern">
    <div class="hero-content">
        <h1 class="hero-title">L'OkazDuCoin</h1>
        <p class="hero-subtitle">Le coin des bonnes affaires</p>
    </div>
</div>
<main class="main-content flex-grow-1"> 
    <div class="container-fluid px-0"> 
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</main>
    
<?php use App\Enums\ArticleStatus; ?>


<?php if(auth()->guard()->check()): ?>
    <?php if(Auth::id() !== $article->user_id): ?>
        <?php
            $statusValue = $article->status instanceof ArticleStatus ? $article->status->value : $article->status;
            $isAvailable = ($statusValue === 'available' && (int)$article->is_sold === 0);
        ?>

      <div class="fixed-bottom action-bar-show animate__animated animate__slideInUp d-flex gap-2 p-3 border-top bg-white">
    
    <button class="btn btn-outline-indigo flex-grow-1 rounded-pill fw-bold" 
           style="border: 2px solid #5fae4e; color: #5fae4e; background-color: transparent;"
            data-bs-toggle="modal" data-bs-target="#offerModal">
        Faire une offre
    </button>

    <?php if($isAvailable): ?>
        
        <button class="btn text-white flex-grow-1 rounded-pill fw-bold shadow-sm border-0" 
                style="background-color: #e65c4f;" 
                data-bs-toggle="modal" data-bs-target="#buyModal">
            Acheter
        </button>
    <?php endif; ?>
</div>
    <?php endif; ?>
<?php endif; ?>


<nav class="fixed-bottom-nav d-flex justify-content-around align-items-center bg-white border-top py-2 shadow-lg">
    
    
    <div class="nav-item">
        <a href="<?php echo e(route('articles.index')); ?>" class="nav-link <?php echo e(request()->routeIs('articles.index') ? 'active' : ''); ?>">
            <i class="fas fa-home fs-5"></i>
            <span class="nav-label">Accueil</span>
        </a>
    </div>

    
    <div class="nav-item">
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-link <?php echo e(request()->routeIs('messages.index') ? 'active' : ''); ?>">
            <div class="position-relative d-inline-block">
                <i class="bi bi-chat-dots-fill fs-5"></i>
                <?php if(isset($navbarNotifications) && $navbarNotifications->count() > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: #c20303; font-size: 0.6rem;">
                        <?php echo e($navbarNotifications->count()); ?>

                    </span>
                <?php endif; ?>
            </div>
            <span class="nav-label">Messages</span>
        </a>
    </div>

    
    <div class="nav-item">
        <a href="<?php echo e(route('articles.create-selection')); ?>" class="nav-link">
            <div class="publish-circle shadow">
                <i class="fas fa-plus text-white"></i>
            </div>
            <span class="publish-label">Vendre</span>
        </a>
    </div>

    
    <div class="nav-item">
        <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#createSearchAlertModal">
            <i class="bi bi-bell-fill fs-5"></i>
            <span class="nav-label">Alertes</span>
        </a>
    </div>

    
    <div class="nav-item">
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('users.show', Auth::id())); ?>" class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                <img src="<?php echo e(auth()->user()->avatar ? asset('storage/avatars/'.auth()->user()->avatar) : asset('img/undraw_profile.svg')); ?>" 
                     class="rounded-circle border <?php echo e(request()->routeIs('users.*') ? 'border-active' : ''); ?>" 
                     style="width: 24px; height: 24px; object-fit: cover;">
                <span class="nav-label">Compte</span>
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="nav-link">
                <i class="fas fa-user-circle fs-5"></i>
                <span class="nav-label">Connexion</span>
            </a>
        <?php endif; ?>
    </div>
</nav>

<div class="modal fade" id="createSearchAlertModal" tabindex="-1" aria-labelledby="createSearchAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-4" style="background: linear-gradient(135deg, var(--primary-color), var(--lb-blue));">
                <h5 class="modal-title text-white fw-bold" id="createSearchAlertModalLabel">
                    <i class="bi bi-bell-fill me-2"></i>Créer une alerte
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?php echo e(route('search.subscribe')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <?php if(auth()->guard()->check()): ?>
                        <p class="text-muted mb-4">Recevez une notification dès qu'un nouvel article correspondant à vos critères est publié.</p>
                        
                        <div class="mb-3">
                            <label for="searchQueryInput" class="form-label fw-bold" style="color: var(--lb-blue);">Mot-clé de recherche</label>
                            <input type="text" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="searchQueryInput" 
                                   name="search_query" 
                                   placeholder="Ex: iPhone 15, Velo de course..." 
                                   required 
                                   minlength="3" 
                                   maxlength="255"
                                   style="border-color: #e2e8f0;">
                            <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Soyez précis pour ne recevoir que les meilleures annonces.</div>
                        </div>
                    <?php else: ?>
                        <div class="alert border-0 rounded-4 p-4 text-center" style="background-color: #eff6ff;">
                            <i class="bi bi-person-circle fs-1 mb-3 d-block" style="color: var(--primary-color);"></i>
                            <h6 class="fw-bold">Connexion requise</h6>
                            <p class="small text-muted mb-3">Vous devez être connecté pour sauvegarder des recherches et créer des alertes.</p>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-primary rounded-pill px-4" style="background-color: var(--primary-color); border: none;">Se connecter</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="modal-footer border-0 pb-4 px-4 justify-content-center gap-3">
                    <button type="button" class="btn btn-lg rounded-pill px-4 fw-bold" 
                            style="color: var(--lb-gray); background-color: #f1f5f9; border: none;"
                            data-bs-dismiss="modal">Annuler</button>
                    <?php if(auth()->guard()->check()): ?>
                        <button type="submit" class="btn btn-lg rounded-pill px-5 fw-bold text-white shadow-sm"
                                style="background-color: var(--secondary-color); border: none;">
                            <i class="bi bi-check2-circle me-2"></i> M'alerter
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>




<div class="modal fade" id="buyModal" tabindex="-1" aria-labelledby="buyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('payment.direct', $article)); ?>" method="GET">
                
                <div class="modal-header border-0 py-4" style="background: linear-gradient(135deg, var(--primary-color), var(--lb-blue));">
                    <h5 class="modal-title text-white fw-bold" id="buyModalLabel">
                        <i class="bi bi-shield-lock-fill me-2"></i>Achat sécurisé
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-cart-check fs-1" style="color: var(--secondary-color);"></i>
                    </div>
                    <p class="fs-5 text-dark">Vous êtes sur le point d'acheter cet article pour :</p>
                    <div class="display-6 fw-bold mb-3" style="color: var(--primary-color);">
                        <?php echo e(number_format($article->price, 2, ',', ' ')); ?> €
                    </div>
                    <p class="text-muted small">
                        En cliquant ci-dessous, vous serez redirigé vers notre plateforme de paiement sécurisée.
                    </p>
                </div>

                <div class="modal-footer border-0 pb-4 px-4 justify-content-center gap-3">
                    <button type="button" class="btn btn-lg rounded-pill px-4 fw-bold" 
                            style="color: var(--lb-gray); background-color: #f1f5f9; border: none;"
                            data-bs-dismiss="modal">Annuler</button>
                    
                    <button type="submit" class="btn btn-lg rounded-pill px-4 fw-bold text-white shadow-sm"
                            style="background-color: var(--secondary-color); border: none;">
                        <i class="bi bi-credit-card me-2"></i> Procéder au paiement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


 
<div class="modal fade" id="offerModal" tabindex="-1" aria-labelledby="offerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?php echo e(route('offers.store')); ?>" method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">
            
            
            <div class="modal-header border-0 py-4" style="background: linear-gradient(135deg, var(--primary-color), var(--lb-blue));">
                <h5 class="modal-title text-white fw-bold" id="offerModalLabel">
                    <i class="bi bi-tags-fill me-2"></i>Faire une offre
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body p-4">
                
                <div class="text-center mb-4 p-3 rounded-4" style="background-color: #f8fafc;">
                    <span class="text-muted d-block small mb-1">Prix de l'annonce</span>
                    <div class="fs-3 fw-bold" style="color: var(--lb-blue);">
                        <?php echo e(number_format($article->price, 2, ',', ' ')); ?> €
                    </div>
                    <div class="mt-2">
                        <small class="px-3 py-1 rounded-pill bg-white border shadow-sm fw-medium">
                            Seuil conseillé : <span style="color: var(--secondary-color);"><?php echo e(number_format($article->price * 0.70, 2, ',', ' ')); ?> €</span>
                        </small>
                    </div>
                </div>

                
                <div class="mb-4">
                    <label for="offer_amount" class="form-label fw-bold" style="color: var(--lb-blue);">Votre proposition</label>
                    <div class="input-group input-group-lg shadow-sm">
                        <input type="number" 
                               class="form-control border-end-0 text-center fw-bold <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="offer_amount" 
                               name="amount"
                               min="<?php echo e($article->price * 0.30); ?>" 
                               max="<?php echo e($article->price); ?>" 
                               step="0.01" 
                               required 
                               placeholder="<?php echo e(number_format($article->price * 0.9, 0)); ?>"
                               style="border-color: #e2e8f0; color: var(--primary-color);">
                        <span class="input-group-text bg-white border-start-0 fw-bold" style="border-color: #e2e8f0; color: var(--lb-gray);">€</span>
                    </div>
                    <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger small mt-2 fw-bold text-center"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mb-2">
                    <label for="offer_message" class="form-label fw-bold small text-muted">Accompagner d'un message (optionnel)</label>
                    <textarea class="form-control rounded-3 border-light-subtle" 
                              id="offer_message" 
                              name="message" 
                              rows="3"
                              placeholder="Bonjour, je vous propose..."></textarea>
                </div>
            </div>

            
            <div class="modal-footer border-0 pb-4 px-4 justify-content-center gap-2">
                <button type="button" class="btn btn-lg rounded-pill px-4 fw-bold" 
                        style="color: var(--lb-gray); background-color: #f1f5f9; border: none;"
                        data-bs-dismiss="modal">Annuler</button>
                
                <button type="submit" class="btn btn-lg rounded-pill px-5 fw-bold text-white shadow-sm"
                        style="background-color: var(--secondary-color); border: none;">
                    Envoyer l’offre
                </button>
            </div>
        </form>
    </div>
</div>
<?php if($errors->has('amount')): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('makeOfferModal')).show();
    });
</script>
<?php endif; ?>
  

<form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
</form>

 <footer class="site-footer bg-white border-top pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3 text-dark">L'Okazcoin</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo e(route('qsn')); ?>" class="text-muted text-decoration-none small">Qui sommes-nous ?</a></li>
                    <li><a href="<?php echo e(route('cdc')); ?>" class="text-muted text-decoration-none small">Charte de bonne conduite</a></li>
                    <li><a href="<?php echo e(route('durabilite')); ?>" class="text-muted text-decoration-none small">Développement durable</a></li>
                    <li><a href="<?php echo e(route('presse')); ?>" class="text-muted text-decoration-none small">Presse</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3 text-dark">Aide & Support</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo e(route('help.center')); ?>" class="text-muted text-decoration-none small">Centre d'aide</a></li>
                    <li><a href="<?php echo e(route('faq')); ?>" class="text-muted text-decoration-none small">FAQ</a></li>
                    <li><a href="<?php echo e(route('cgv')); ?>" class="text-muted text-decoration-none small">Conditions de Vente</a></li>
                    <li><a href="<?php echo e(route('cgtd')); ?>" class="text-muted text-decoration-none small">Échanges et Dons</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3 text-dark">Communauté</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo e(route('forum')); ?>" class="text-muted text-decoration-none small">Forum</a></li>
                    <li><a href="<?php echo e(route('pvp')); ?>" class="text-muted text-decoration-none small">Confidentialité</a></li>
                    <li><a href="<?php echo e(route('securite')); ?>" class="text-muted text-decoration-none small">Sécurité</a></li>
                    <?php if(auth()->guard()->check()): ?>
                    <li class="mt-2">
                        <a href="#" class="text-danger text-decoration-none small fw-bold" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-6 col-lg-3 text-lg-end">
               <div class="mb-3">
                    <img src="<?php echo e(asset('assets/images/1.png')); ?>" alt="Logo Okazcoin" style="width: 130px; height: auto;">
                </div>
                  <div class="d-flex justify-content-lg-end gap-3 mt-2">
                    <a href="https://www.facebook.com/profile.php?id=61583318524102" class="text-muted fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
        </div>

        <hr class="my-4 text-muted opacity-25">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted small mb-0">© <?php echo e(date('Y')); ?> L'OkazuCoin - Tous droits réservés</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <ul class="list-inline mb-0 small">
                    <li class="list-inline-item"><a href="<?php echo e(route('pvp')); ?>" class="text-muted text-decoration-none">Vie privée</a></li>
                    <li class="list-inline-item text-muted mx-1">·</li>
                    <li class="list-inline-item"><a href="<?php echo e(route('cgv')); ?>" class="text-muted text-decoration-none">Mentions légales</a></li>
                    <li class="list-inline-item text-muted mx-1">·</li>
                    <li class="list-inline-item"><a href="<?php echo e(route('cookies')); ?>" class="text-muted text-decoration-none">Cookies</a></li>
                </ul>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4">
                    <i class="bi bi-box-arrow-right text-danger display-4 mb-3"></i>
                    <h5 class="fw-bold">Déconnexion</h5>
                    <p class="text-muted small">Êtes-vous sûr de vouloir quitter votre session ?</p>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4" id="confirmLogoutBtn">Se déconnecter</button>
                </div>
            </div>
        </div>
    </div>

    
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
        <?php echo csrf_field(); ?>
    </form>
</footer>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }

    // On définit le refus par défaut (Privacy First)
    gtag('consent', 'default', {
        'ad_storage': 'denied',
        'analytics_storage': 'denied'
    });

    // Fonction pour activer le tracking si le consentement est présent
    function checkConsent() {
        // Remplace 'cookie_consent' par le nom du cookie utilisé par ton plugin
        if (document.cookie.split(';').some((item) => item.trim().startsWith('cookie_consent=true'))) {
            gtag('consent', 'update', {
                'analytics_storage': 'granted'
            });
            gtag('js', new Date());
            gtag('config', 'G-XXXXXXXXXX', { 'anonymize_ip': true });
            console.log('Analytics activé : Consentement reçu.');
        }
    }

    // On vérifie au chargement
    window.onload = checkConsent;
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
        if (confirmLogoutBtn) {
            confirmLogoutBtn.addEventListener('click', function() {
                document.getElementById('logout-form').submit();
            });
        }
    });
</script>

<style>
    .site-footer ul li { margin-bottom: 0.4rem; }
    .site-footer a:hover { color: #007782 !important; text-decoration: underline !important; }
    .site-footer .text-danger:hover { color: #dc3545 !important; }
</style>

<style>
    /* Footer */
    .site-footer {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        background-color: #f8fafc; /* Fond très léger pour séparer du blanc */
    }
    .site-footer a:hover {
        color: var(--primary-color) !important; /* Indigo au lieu du bleu Vinted */
        text-decoration: underline !important;
    }

    /* Bandeau Cookies Corrigé */
    #cookie-consent-banner {
        background-color: #ffffff !important;
        border-top: 3px solid var(--primary-color) !important; /* Ton Indigo OkazDuCoin */
        box-shadow: 0 -5px 25px rgba(0, 0, 0, 0.1) !important;
        padding: 20px !important;
        font-family: 'Poppins', sans-serif !important;
    }

    /* Bouton Accepter (Indigo) */
    #cookie-consent-banner .btn-accept {
        background-color: var(--primary-color) !important;
        color: white !important;
        border-radius: 50px !important;
        padding: 8px 25px !important;
        border: none !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
    }

    #cookie-consent-banner .btn-accept:hover {
        background-color: var(--lb-blue) !important; /* Indigo plus foncé au hover */
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Bouton Refuser */
    #cookie-consent-banner .btn-settings {
        background-color: transparent !important;
        color: var(--lb-gray) !important;
        text-decoration: none !important;
        font-size: 0.85rem !important;
        font-weight: 500;
        border: none !important;
        margin-right: 15px !important;
    }
    
    #cookie-consent-banner .btn-settings:hover {
        color: var(--lb-blue) !important;
        text-decoration: underline !important;
    }
    :root {
    --indigo:       #e65c4f;
    --indigo-dark:  #1e1b4b;
    --indigo-soft:  #eef2ff;
    --emerald:      #10b981;
    --gray:         #64748b;
    --light:        #f8fafc;
    --radius:       1.25rem;
    --shadow:       0 4px 24px rgba(79,70,229,0.10);
    --shadow-lg:    0 8px 40px rgba(79,70,229,0.15);
}
</style>
<!-- 🧱 Dépendances principales -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" 
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" 
        crossorigin="anonymous"></script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo e(asset('assets/js/jquery-2.1.0.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/popper.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/bootstrap.min.js')); ?>"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
    use Whitecube\LaravelCookieConsent\Facades\Cookies;
    
?>

<?php if(Cookies::hasConsentFor('analytics')): ?> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-XXXXX-Y"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-XXXXX-Y');
    </script>
<?php endif; ?>


<?php if(Cookies::hasConsentFor('marketing')): ?>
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
<?php endif; ?>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script src="<?php echo e(asset('assets/js/custom.js')); ?>"></script>
    <script src="https://cdn.jsdelivr.net/gh/BlackrockDigital/startbootstrap-sb-admin-2@master/js/sb-admin-2.min.js"></script>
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
        

document.addEventListener('DOMContentLoaded', () => {

    const toggle = document.getElementById('theme-toggle');

    // thème sauvegardé
    const savedTheme = localStorage.getItem('theme');

    // thème système
    const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    const theme = savedTheme || (systemDark ? 'dark' : 'light');

    document.documentElement.setAttribute('data-theme', theme);

    updateIcon(theme);

    toggle?.addEventListener('click', () => {

        const current = document.documentElement.getAttribute('data-theme');

        const next = current === 'dark'
            ? 'light'
            : 'dark';

        document.documentElement.setAttribute('data-theme', next);

        localStorage.setItem('theme', next);

        updateIcon(next);
    });

    function updateIcon(theme) {

        toggle.innerHTML = theme === 'dark'
            ? '<i class="bi bi-sun-fill"></i>'
            : '<i class="bi bi-moon-stars-fill"></i>';
    }
});
    </script>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\projet-l11\resources\views/layouts/app3.blade.php ENDPATH**/ ?>