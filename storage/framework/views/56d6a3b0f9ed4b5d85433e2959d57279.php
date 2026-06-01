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
    /* --- VARIABLES GLOBALES --- */
    :root {
        --primary-indigo: #4f46e5;      /* Indigo principal */
        --deep-indigo: #e65c4f;         /* Indigo nuit (Textes & Headers) */
        --secondary-emerald: #10b981;   /* Émeraude (Actions positives) */
        --lb-gray: #64748b;             /* Gris ardoise (Textes secondaires) */
        --light-bg: #ffffff;
    }

    /* BARRE DE NAVIGATION BASSE */
    .fixed-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 75px;
        z-index: 1040;
        background-color: var(--light-bg) !important;
        box-shadow: 0 -4px 15px rgba(30, 27, 75, 0.08); 
        border-top: 1px solid #f1f5f9;
        padding: 10px 0;
    }

    .nav-item {
        flex: 1;
        text-align: center;
    }

    /* Liens et Icônes */
    .fixed-bottom-nav .nav-link {
        color: var(--lb-gray) !important; /* Gris par défaut pour le repos visuel */
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.2s ease;
    }

    .fixed-bottom-nav .nav-link i {
        font-size: 1.3rem;
        margin-bottom: 2px;
    }

    /* État actif ou survolé : Indigo */
    .fixed-bottom-nav .nav-link:hover,
    .fixed-bottom-nav .nav-link.active {
        color: var(--primary-indigo) !important;
        transform: translateY(-2px);
    }

    .nav-label {
        font-size: 0.7rem;
        font-weight: 600;
        display: block;
    }

    /* BOUTON VENDRE (Cercle Émeraude) */
    .publish-circle {
        width: 50px;
        height: 50px;
        background-color: var(--secondary-emerald) !important;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: -30px; /* Effet flottant */
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .publish-circle i {
        color: white !important;
        font-size: 1.3rem !important;
        margin-bottom: 0 !important; /* Reset du margin des autres icônes */
    }
.app-premium-icon-btn {
    width: 42px;
    height: 42px;
    border-radius: 15px;
    background: var(--card-bg);
    color: var(--text-primary);
    border: 1px solid var(--border-color) !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
    .publish-circle:hover {
        transform: scale(1.1) rotate(90deg);
    }

    .publish-label {
        color: var(--secondary-emerald) !important;
        font-size: 0.7rem;
        font-weight: 700;
        margin-top: 4px;
        display: block;
    }

    /* Bordure active Avatar */
    .border-active {
        border: 2px solid var(--primary-indigo) !important;
    }

    /* FOOTER & AUTRES ÉLÉMENTS DU TEMPLATE */
    .site-footer {
        background-color: #f8fafc;
        color: var(--deep-indigo);
        padding: 40px 0 20px 0;
        border-top: 1px solid #e2e8f0;
    }

    .site-footer ul li a:hover {
        color: var(--primary-indigo) !important;
        text-decoration: underline !important;
    }

    body {
        padding-bottom: 85px; /* Espace pour la barre */
     background-color: var(--bg-primary);
    }
   .rounded-top-5 { border-radius: 2.5rem 2.5rem 0 0 !important; }

/* Barre de drag */
.drag-handle-container {
    padding: 12px 0;
    display: flex;
    justify-content: center;
}
.drag-handle {
    width: 45px;
    height: 5px;
    background: #e2e8f0;
    border-radius: 10px;
}

/* Grille et Cartes */
.explorer-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.explorer-card {
    display: flex;
    align-items: center;
    padding: 16px;
    background: #f8fafc;
    border-radius: 20px;
    text-decoration: none !important;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.explorer-card:hover, .explorer-card:active {
    background: #ffffff;
    border-color: #e2e8f0;
    transform: scale(0.98);
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}

/* Icones avec ombres colorées */
.explorer-icon-wrapper {
    width: 52px;
    height: 52px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
    margin-right: 16px;
}

.shadow-indigo { box-shadow: 0 8px 15px rgba(79, 70, 229, 0.25); }
.shadow-warning { box-shadow: 0 8px 15px rgba(255, 193, 7, 0.25); }
.shadow-success { box-shadow: 0 8px 15px rgba(25, 135, 84, 0.25); }

/* Texte */
.explorer-content {
    display: flex;
    flex-direction: column;
}

.explorer-title {
    color: var(--indigo-night);
    font-weight: 700;
    font-size: 1.1rem;
    line-height: 1.2;
}

.explorer-desc {
    color: #64748b;
    font-size: 0.85rem;
}

.explorer-arrow {
    margin-left: auto;
    color: #cbd5e1;
    font-size: 1.2rem;
}

/* Bouton fermer personnalisé */
.btn-close-custom {
    border: none;
    background: #f1f5f9;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-size: 0.8rem;
    transition: all 0.2s;
}
.btn-close-custom:hover { background: #e2e8f0; }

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
/* DARK MODE - OVERRIDE FINAL */
[data-theme="dark"] body,
[data-theme="dark"] main,
[data-theme="dark"] .main-content {
    background: var(--bg-primary) !important;
    color: var(--text-primary) !important;
}

/* Header / navbar */
[data-theme="dark"] header,
[data-theme="dark"] .navbar,
[data-theme="dark"] .bg-white {
    background: var(--bg-secondary) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

/* Barre du bas */
[data-theme="dark"] .fixed-bottom-nav {
    background: var(--bg-secondary) !important;
    border-top-color: var(--border-color) !important;
}

/* Bouton vendre cercle */
[data-theme="dark"] .publish-circle {
    border-color: var(--bg-secondary) !important;
}

/* Footer */
[data-theme="dark"] .site-footer,
[data-theme="dark"] footer {
    background: var(--bg-secondary) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

/* Cartes / blocs blancs */
[data-theme="dark"] .card,
[data-theme="dark"] .explorer-card,
[data-theme="dark"] .product-item-container,
[data-theme="dark"] .dropdown-menu,
[data-theme="dark"] .modal-content,
[data-theme="dark"] .list-group-item,
[data-theme="dark"] .chat-v2-panel {
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

/* Hover explorer */
[data-theme="dark"] .explorer-card:hover,
[data-theme="dark"] .explorer-card:active {
    background: #263449 !important;
    border-color: var(--border-color) !important;
}

/* Textes */
[data-theme="dark"] .text-dark,
[data-theme="dark"] .explorer-title,
[data-theme="dark"] .dropdown-item,
[data-theme="dark"] .nav-link {
    color: var(--text-primary) !important;
}

[data-theme="dark"] .text-muted,
[data-theme="dark"] .explorer-desc {
    color: var(--text-secondary) !important;
}

/* Inputs */
[data-theme="dark"] input,
[data-theme="dark"] textarea,
[data-theme="dark"] select,
[data-theme="dark"] .form-control,
[data-theme="dark"] .form-select,
[data-theme="dark"] .input-group-text {
    background: #111827 !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

[data-theme="dark"] input::placeholder,
[data-theme="dark"] textarea::placeholder {
    color: #94a3b8 !important;
}

/* Boutons gris/blancs */
[data-theme="dark"] .btn-light,
[data-theme="dark"] .btn-white,
[data-theme="dark"] .btn-close-custom {
    background: #1e293b !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

/* Images */
[data-theme="dark"] img {
    background: transparent !important;
}
</style>

    <title><?php echo $__env->yieldContent('title', 'L\'okazcoin - Le coin des bonnes affaires'); ?></title>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="d-flex flex-column min-vh-100">
<header class="navbar fixed-top bg-white shadow-sm border-bottom"
        style="z-index: 1030;">

    <div class="container px-2 px-md-4 py-2">
        <div class="d-grid align-items-center w-100"
             style="grid-template-columns: 48px 1fr 48px;">

            
            <div class="d-flex justify-content-start">
                <button id="theme-toggle"
                        class="app-premium-icon-btn border-0"
                        type="button">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
            </div>

            
            <div class="text-center">
                <a href="<?php echo e(url('/')); ?>"
                   class="text-decoration-none d-inline-block">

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

            
            <div class="d-flex justify-content-end">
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
                                      style="font-size: 0.65rem; background-color: #ef4444;">
                                    <?php echo e($notificationCount > 99 ? '99+' : $notificationCount); ?>

                                    <span class="visually-hidden">notifications non lues</span>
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
                                 style="background: linear-gradient(135deg, var(--primary-indigo), #6366f1);">

                                <h6 class="mb-0 fw-bold">Notifications</h6>

                                <small class="opacity-75">
                                    <?php echo e($notificationCount); ?> non lue<?php echo e($notificationCount > 1 ? 's' : ''); ?>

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
                                        $message = 'De ' . ($data['sender_name'] ?? 'Inconnu') . ' : ' . ($data['article_name'] ?? $data['echange_name'] ?? 'Message');
                                    } elseif ($notification->type === 'App\Notifications\NewDisputeNotification') {
                                        $icon = 'bi bi-exclamation-triangle';
                                        $bgColor = 'background-color:#fff1f2;color:#e11d48;';
                                        $message = 'Nouveau litige créé';
                                    } elseif ($notification->type === 'App\Notifications\DisputeResolvedNotification') {
                                        $icon = 'bi bi-check-circle';
                                        $bgColor = 'background-color:#ecfdf5;color:#10b981;';
                                        $message = 'Litige résolu';
                                    }
                                ?>

                                <a href="<?php echo e(route('notifications.read', $notification->id)); ?>"
                                   class="dropdown-item d-flex align-items-start gap-3 py-3 border-bottom">

                                    <div class="flex-shrink-0">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width: 40px; height: 40px; <?php echo e($bgColor); ?>">
                                            <i class="<?php echo e($icon); ?> fs-5"></i>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <p class="mb-1 small fw-medium text-wrap"
                                           style="color: var(--text-primary);">
                                            <?php echo e($message); ?>

                                        </p>

                                        <small class="text-muted small">
                                            <?php echo e($notification->created_at->diffForHumans()); ?>

                                        </small>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="dropdown-item text-center py-5 text-muted">
                                    <i class="bi bi-bell-slash fs-2 mb-2 d-block opacity-25"></i>
                                    <p class="mb-0 small">Aucune notification</p>
                                </div>
                            <?php endif; ?>

                            <a href="<?php echo e(route('notifications.index')); ?>"
                               class="dropdown-item text-center py-3 border-top fw-bold small"
                               style="color: var(--primary-indigo); background: var(--bg-secondary);">
                                Voir toutes les notifications
                            </a>

                        </div>
                    </div>
                <?php endif; ?>

                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>"
                       class="btn btn-outline-primary rounded-pill px-3">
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


<?php if(auth()->guard()->check()): ?>
    <?php
        // On essaie de récupérer l'objet, qu'il s'appelle $echange ou $article
        $item = $echange ?? $article ?? null;
    ?>

    <?php if($item && Auth::id() !== $item->user_id): ?>
        <?php
            // On s'assure de comparer des valeurs brutes (string ou int) si l'Enum pose souci
            $currentStatus = $item->status->value ?? $item->status;
            
            $isAvailable = $currentStatus === \App\Enums\EchangeStatus::AVAILABLE->value;
            $isReserved  = $currentStatus === \App\Enums\EchangeStatus::RESERVED->value;
            $isPending   = $currentStatus === \App\Enums\EchangeStatus::PENDING->value;

            $isFinalStatus = in_array($currentStatus, [
                \App\Enums\EchangeStatus::EXCHANGED->value,
                \App\Enums\EchangeStatus::SOLD->value,
                \App\Enums\EchangeStatus::RETIRED->value,
                \App\Enums\EchangeStatus::COMPLETED->value,
            ]);

            // Vérification des requêtes existantes
            $userHasPendingReservationRequest = \App\Models\ReservationRequest::where('echange_id', $item->id)
                ->where('requester_id', Auth::id())
                ->where('status', \App\Enums\ReservationRequestStatus::PENDING->value)
                ->exists();

            $userHasPendingExchangeOffer = \App\Models\OffreEchange::where('echange_cible_id', $item->id)
                ->where('proposeur_id', Auth::id())
                ->where('status', \App\Enums\OffreEchangeStatus::PENDING->value)
                ->exists();
        ?>

<div class="fixed-bottom animate__animated animate__slideInUp d-flex gap-2 p-3 bg-white shadow-lg border-top" 
             style="z-index: 1040; bottom: 70px; border-radius: 20px 20px 0 0;">
           <?php if($isAvailable || $isPending): ?>
                <?php if(!$userHasPendingReservationRequest): ?>
                    <button class="btn btn-outline-indigo flex-grow-1 rounded-pill fw-bold" 
                            style="border: 2px solid #4f46e5; color: #4f46e5; background-color: transparent;"
                            data-bs-toggle="modal" data-bs-target="#requestReservationModal">
                        Réserver
                    </button>
                <?php else: ?>
                    <button class="btn btn-light flex-grow-1 rounded-pill fw-bold text-info border" disabled>
                        En attente...
                    </button>
                <?php endif; ?>
            <?php elseif($isReserved): ?>
                <button class="btn btn-light flex-grow-1 rounded-pill fw-bold text-warning border" disabled>
                    Déjà réservé
                </button>
            <?php endif; ?>

            
            <?php if(!$isFinalStatus): ?>
                <?php if(!$userHasPendingExchangeOffer): ?>
                    <button class="btn text-white flex-grow-1 rounded-pill fw-bold shadow-sm border-0" 
                            style="background-color: var(--primary-indigo);"
                            data-bs-toggle="modal" data-bs-target="#proposeExchangeModal">
                        Faire une offre
                    </button>
                <?php else: ?>
                    <button class="btn btn-light flex-grow-1 rounded-pill fw-bold text-info border" disabled>
                        Offre envoyée
                    </button>
                <?php endif; ?>
            <?php else: ?>
                <button class="btn btn-light flex-grow-1 rounded-pill fw-bold text-danger border" disabled>
                    <?php echo e($item->status->label()); ?>

                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<nav class="fixed-bottom-nav d-flex justify-content-around align-items-center shadow-lg" style="z-index: 1050;">
    
    
    <div class="nav-item">
        <a href="<?php echo e(route('articles.index')); ?>" class="nav-link <?php echo e(request()->is('/') || request()->routeIs('articles.index') ? 'active' : ''); ?>">
            <i class="fas fa-home"></i>
            <span class="nav-label">Accueil</span>
        </a>
    </div>

    
    <div class="nav-item">
        <a href="#" class="nav-link <?php echo e(request()->routeIs('echanges.*') ? 'active' : ''); ?>" data-bs-toggle="offcanvas" data-bs-target="#explorerMenu">
            <i class="fas fa-search"></i>
            <span class="nav-label">Explorer</span>
        </a>
    </div>

    
    <div class="nav-item">
        <a href="<?php echo e(route('articles.create-selection')); ?>" class="nav-link">
            <div class="publish-circle shadow">
                <i class="fas fa-plus"></i>
            </div>
            <span class="publish-label">Vendre</span>
        </a>
    </div>

    
    <div class="nav-item">
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-link <?php echo e(request()->routeIs('messages.*') ? 'active' : ''); ?>">
            <div class="position-relative d-inline-block">
                <i class="bi bi-chat-dots-fill"></i>
                <?php if(isset($navbarNotifications) && $navbarNotifications->count() > 0): ?>
                    
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--primary-indigo); font-size: 0.6rem;">
                        <?php echo e($navbarNotifications->count()); ?>

                    </span>
                <?php endif; ?>
            </div>
            <span class="nav-label">Messages</span>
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
                <i class="fas fa-user-circle"></i>
                <span class="nav-label">Connexion</span>
            </a>
        <?php endif; ?>
    </div>
</nav>

<div class="offcanvas offcanvas-bottom rounded-top-5 border-0 shadow-lg" tabindex="-1" id="explorerMenu" style="height: auto;">
    
    <div class="drag-handle-container">
        <div class="drag-handle"></div>
    </div>
    
    <div class="offcanvas-header px-4 pt-0 pb-3">
        <div>
            <h5 class="offcanvas-title fw-800 mb-1" style="color: var(--indigo-night); font-size: 1.4rem;">Explorer</h5>
            <p class="text-muted small mb-0">Trouvez votre bonheur parmi nos catégories</p>
        </div>
        <button type="button" class="btn-close-custom" data-bs-dismiss="offcanvas">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body px-4 pb-5">
        <div class="explorer-grid">
            
            <a href="<?php echo e(route('articles.index')); ?>" class="explorer-card">
                <div class="explorer-icon-wrapper bg-indigo-main shadow-indigo">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="explorer-content">
                    <span class="explorer-title">Ventes</span>
                    <span class="explorer-desc">Articles d'occasion</span>
                </div>
                <div class="explorer-arrow">
                    <i class="bi bi-chevron-right"></i>
                </div>
            </a>

            
            <a href="<?php echo e(route('echanges.index')); ?>" class="explorer-card">
                <div class="explorer-icon-wrapper bg-warning shadow-warning">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <div class="explorer-content">
                    <span class="explorer-title">Troc / Échanges</span>
                    <span class="explorer-desc">Donnez une seconde vie</span>
                </div>
                <div class="explorer-arrow">
                    <i class="bi bi-chevron-right"></i>
                </div>
            </a>

            
            <a href="<?php echo e(route('donations.index')); ?>" class="explorer-card">
                <div class="explorer-icon-wrapper bg-success shadow-success">
                    <i class="bi bi-heart-fill"></i>
                </div>
                <div class="explorer-content">
                    <span class="explorer-title">Dons</span>
                    <span class="explorer-desc">Générosité partagée</span>
                </div>
                <div class="explorer-arrow">
                    <i class="bi bi-chevron-right"></i>
                </div>
            </a>
        </div>
    </div>
</div>

<div class="modal fade" id="createSearchAlertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('search.subscribe')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="modal-header border-0 py-3 px-4" style="background:#1e1b4b;">
                    <h5 class="modal-title fw-700 text-white fs-6">
                        <i class="bi bi-bell-fill me-2 text-info"></i>
                        Créer une alerte de recherche
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <?php if(auth()->guard()->check()): ?>
                        <p class="text-muted mb-3">
                            Entrez le mot-clé ou la phrase pour laquelle vous souhaitez recevoir une notification lorsqu'un nouvel article correspondant sera disponible.
                        </p>
                        <div class="mb-3">
                            <label for="searchQueryInput" class="form-label fw-600">Votre recherche :</label>
                            <input type="text" 
                                   class="form-control border-2 bg-light shadow-none" 
                                   id="searchQueryInput" 
                                   name="search_query" 
                                   placeholder="Ex: iPhone 13, Guitare Fender, etc." 
                                   required 
                                   minlength="3" 
                                   maxlength="255">
                            <div class="form-text">Soyez aussi précis que possible pour de meilleurs résultats.</div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info border-0 rounded-3" role="alert">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Vous devez être <a href="<?php echo e(route('login')); ?>" class="fw-600">connecté</a> pour créer des alertes de recherche.
                        </div>
                    <?php endif; ?>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <?php if(auth()->guard()->check()): ?>
                        <button type="submit" class="btn-cta-primary" style="width:auto;padding:10px 24px;">
                            <i class="bi bi-bell-fill me-2"></i>M'alerter
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="proposeExchangeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('offre_echanges.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="modal-header border-0 py-3 px-4" style="background:#1e1b4b;">
                    <h5 class="modal-title fw-700 text-white fs-6">
                        <i class="bi bi-arrow-left-right me-2 text-info"></i>
                        Proposer un échange : <span class="text-info"><?php echo e($echange->name); ?></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    
                    <div class="mb-4">
                        <label class="form-label fw-600 mb-2">
                            Article que vous souhaitez obtenir (celui de <?php echo e($echange->user->name ?? 'cet utilisateur'); ?>) :
                        </label>
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <img src="<?php echo e($echange->getMainPhotoUrlAttribute()); ?>" 
                                 alt="<?php echo e($echange->name); ?>" 
                                 class="rounded-3 me-3" 
                                 style="width: 70px; height: 70px; object-fit: cover;">
                            <div>
                                <h6 class="mb-1 fw-700"><?php echo e($echange->name); ?></h6>
                                <p class="small text-muted mb-0"><?php echo e(Str::limit($echange->description, 50)); ?></p>
                            </div>
                        </div>
                        <input type="hidden" name="echange_cible_id" value="<?php echo e($echange->id); ?>">
                        <input type="hidden" name="receveur_id" value="<?php echo e($echange->user_id); ?>">
                    </div>

                    <hr class="my-4">

                    
                    <div class="mb-3">
                        <label for="propose_type" class="form-label fw-600">Votre proposition d'échange :</label>
                        <select class="form-select border-2 bg-light shadow-none" id="propose_type" name="propose_type" required>
                            <option value="">Sélectionnez une option</option>
                            <option value="my_listed_item">Un de mes articles listés</option>
                            <option value="new_item">Un article non listé / à décrire</option>
                        </select>
                    </div>

                    
                    <div id="my_listed_item_section" style="display: none;">
    <div class="mb-3">
        <label for="echange_propose_id" class="form-label fw-600">Choisissez un de vos articles :</label>
        <select class="form-select border-2 bg-light shadow-none" id="echange_propose_id" name="echange_propose_id">
            <option value="" data-image="">-- Sélectionnez un article --</option>
            <?php $__currentLoopData = Auth::user()->echanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $myEchange): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
                <option value="<?php echo e($myEchange->id); ?>" data-image="<?php echo e($myEchange->getMainPhotoUrlAttribute()); ?>">
                    <?php echo e($myEchange->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        
        
        <div id="selected_item_preview" class="mt-3 p-2 border rounded-3 bg-white d-none animate__animated animate__fadeIn">
            <div class="d-flex align-items-center">
                <img src="" id="preview_img" class="rounded-2 me-3" style="width: 60px; height: 60px; object-fit: cover;">
                <div>
                    <span class="fw-bold d-block" id="preview_name"></span>
                    <span class="text-muted small">Article sélectionné pour l'échange</span>
                </div>
            </div>
        </div>

        <?php $__errorArgs = ['echange_propose_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger small mt-1"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>
                    
                    <div id="new_item_section" style="display: none;">
                        <div class="mb-3">
                            <label for="description_propose_hors_bdd" class="form-label fw-600">Décrivez l'article que vous proposez :</label>
                            <textarea class="form-control border-2 bg-light shadow-none" 
                                      id="description_propose_hors_bdd" 
                                      name="description_propose_hors_bdd" 
                                      rows="3"
                                      placeholder="Décrivez votre article en détail…"></textarea>
                            <?php $__errorArgs = ['description_propose_hors_bdd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label for="photos_propose_hors_bdd" class="form-label fw-600">Photos de votre article (max 3) :</label>
                            <div class="input-group">
                                <label class="input-group-text bg-white border-2 border-end-0">
                                    <i class="bi bi-image text-muted"></i>
                                </label>
                                <input type="file" 
                                       class="form-control border-2 border-start-0 bg-white shadow-none" 
                                       id="photos_propose_hors_bdd" 
                                       name="photos_propose_hors_bdd[]" 
                                       multiple 
                                       accept="image/*">
                            </div>
                            <?php $__errorArgs = ['photos_propose_hors_bdd.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label for="message" class="form-label fw-600">Message d'accompagnement (facultatif) :</label>
                        <textarea class="form-control border-2 bg-light shadow-none" 
                                  id="message" 
                                  name="message" 
                                  rows="3"
                                  placeholder="Ajoutez un message personnalisé…"></textarea>
                    </div>

                    <div id="propose-error-message" class="alert alert-danger d-none mt-3 rounded-3 border-0"></div>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-cta-primary" style="width:auto;padding:10px 24px;">
                        <i class="bi bi-send-fill me-2"></i>Envoyer la proposition
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="requestReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('reservation.request', $echange->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="modal-header border-0 py-3 px-4" style="background:#1e1b4b;">
                    <h5 class="modal-title fw-700 text-white fs-6">
                        <i class="bi bi-bookmark-check-fill me-2 text-info"></i>
                        Demander une réservation
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    
                    <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-4">
                        <img src="<?php echo e($echange->getMainPhotoUrlAttribute()); ?>" 
                             alt="<?php echo e($echange->name); ?>" 
                             class="rounded-3 me-3" 
                             style="width: 70px; height: 70px; object-fit: cover;">
                        <div>
                            <h6 class="mb-1 fw-700"><?php echo e($echange->name); ?></h6>
                            <p class="small text-muted mb-0">Propriétaire : <?php echo e($echange->user->name ?? 'Inconnu'); ?></p>
                        </div>
                    </div>

                    <p class="text-muted mb-3">
                        Le propriétaire recevra votre demande et pourra l'accepter ou la refuser. Si elle est acceptée, une réservation sera confirmée.
                    </p>

                    <div class="mb-3">
                        <label for="reservation_message" class="form-label fw-600">Message au propriétaire (facultatif) :</label>
                        <textarea class="form-control border-2 bg-light shadow-none" 
                                  id="reservation_message" 
                                  name="message" 
                                  rows="3" 
                                  placeholder="Ex: Je suis très intéressé par cet article, je peux venir le récupérer demain."></textarea>
                    </div>

                    <div id="reservation-error-message" class="alert alert-danger d-none mt-3 rounded-3 border-0"></div>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-cta-primary" style="width:auto;padding:10px 24px;">
                        <i class="bi bi-send-fill me-2"></i>Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
</form>

 <footer class="site-footer bg-white border-top pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3 text-dark">L'OkazDuCoin</h6>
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
                <p class="text-muted small mb-0">© <?php echo e(date('Y')); ?> L'OkazDuCoin - Tous droits réservés</p>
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
    .site-footer .text-danger:hover { color: #4f46e5 !important; }
</style>

<style>
    .site-footer {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }
    .site-footer ul li {
        margin-bottom: 0.5rem;
    }
    .site-footer a:hover {
        color: #007782 !important; /* Couleur type Vinted */
        text-decoration: underline !important;
    }
    .site-footer h6 {
        letter-spacing: 0.05rem;
    }
    #cookie-consent-banner {
    background-color: #ffffff !important;
    border-top: 3px solid #4f46e5 !important; /* Ton rouge OkazDuCoin */
    box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1) !important;
    padding: 20px !important;
    font-family: 'Poppins', sans-serif !important;
}

/* Texte du bandeau */
#cookie-consent-banner p {
    color: #333 !important;
    font-size: 0.9rem !important;
    line-height: 1.5 !important;
}

/* Bouton Accepter (Le plus visible) */
#cookie-consent-banner .btn-accept {
    background-color: #4f46e5 !important;
    color: white !important;
    border-radius: 50px !important; /* Style pilule comme tes boutons de menu */
    padding: 8px 25px !important;
    border: none !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
}

#cookie-consent-banner .btn-accept:hover {
    background-color: #4f46e5 !important;
    transform: translateY(-2px);
}

/* Bouton Refuser ou Paramètres */
#cookie-consent-banner .btn-settings {
    background-color: transparent !important;
    color: #757575 !important;
    text-decoration: underline !important;
    font-size: 0.8rem !important;
    border: none !important;
    margin-right: 15px !important;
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
document.addEventListener('DOMContentLoaded', function() {
    const selectElement = document.getElementById('echange_propose_id');
    const previewContainer = document.getElementById('selected_item_preview');
    const previewImg = document.getElementById('preview_img');
    const previewName = document.getElementById('preview_name');

    selectElement.addEventListener('change', function() {
        // Récupérer l'option sélectionnée
        const selectedOption = this.options[this.selectedIndex];
        const imageUrl = selectedOption.getAttribute('data-image');
        const itemName = selectedOption.text;

        if (imageUrl && imageUrl !== "") {
            // Mettre à jour l'image et le texte
            previewImg.src = imageUrl;
            previewName.textContent = itemName;
            
            // Afficher le conteneur
            previewContainer.classList.remove('d-none');
        } else {
            // Cacher si aucune sélection valide
            previewContainer.classList.add('d-none');
        }
    });

    // Gestion de l'affichage des sections (déjà existante normalement, à adapter si besoin)
    const proposeType = document.getElementById('propose_type');
    const listedSection = document.getElementById('my_listed_item_section');
    const newSection = document.getElementById('new_item_section');

    proposeType.addEventListener('change', function() {
        if (this.value === 'my_listed_item') {
            listedSection.style.display = 'block';
            newSection.style.display = 'none';
        } else if (this.value === 'new_item') {
            listedSection.style.display = 'none';
            newSection.style.display = 'block';
            previewContainer.classList.add('d-none'); // Cacher l'aperçu si on change de type
        } else {
            listedSection.style.display = 'none';
            newSection.style.display = 'none';
        }
    });
});
</script>
    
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

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script src="<?php echo e(asset('assets/js/custom.js')); ?>"></script>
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
</html><?php /**PATH C:\xampp\projet-l11\resources\views/layouts/app4.blade.php ENDPATH**/ ?>