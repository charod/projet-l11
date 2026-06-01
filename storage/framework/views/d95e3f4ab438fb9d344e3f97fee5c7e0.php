<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">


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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<?php echo $__env->yieldPushContent('styles'); ?>
<style>
    :root {
        --primary-indigo: #4f46e5;
        --deep-indigo: #1e1b4b;
        --secondary-emerald: #10b981;
        --lb-gray: #64748b;
        --light-bg: #ffffff;
    }

    html, body {
        overflow-x: hidden;
    }
.app-premium-header {
    z-index: 3000 !important;
}

.app-premium-header .dropdown {
    position: relative;
}
.alerts-wrapper {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.custom-alert {
    border: none;
    border-radius: 24px;
    padding: 18px 22px;
    display: flex;
    align-items: flex-start;
    gap: 16px;

    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);

    box-shadow:
        0 10px 30px rgba(15,23,42,.06),
        inset 0 1px 0 rgba(255,255,255,.4);

    animation: alertFade .35s ease;
}

.custom-alert-icon {
    width: 46px;
    height: 46px;
    border-radius: 16px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    font-size: 1.15rem;
}

.custom-alert-content {
    flex: 1;
    font-size: .95rem;
}

.custom-alert-title {
    font-weight: 800;
    margin-bottom: 4px;
}

.custom-alert-list {
    padding-left: 18px;
}

.custom-alert-list li {
    margin-bottom: 4px;
}

/* SUCCESS */
.custom-alert-success {
    background: rgba(16,185,129,.10);
    color: #065f46;
}

.custom-alert-success .custom-alert-icon {
    background: rgba(16,185,129,.15);
    color: #10b981;
}

/* INFO */
.custom-alert-info {
    background: rgba(59,130,246,.10);
    color: #1e40af;
}

.custom-alert-info .custom-alert-icon {
    background: rgba(59,130,246,.15);
    color: #3b82f6;
}

/* WARNING */
.custom-alert-warning {
    background: rgba(245,158,11,.10);
    color: #92400e;
}

.custom-alert-warning .custom-alert-icon {
    background: rgba(245,158,11,.15);
    color: #f59e0b;
}

/* DANGER */
.custom-alert-danger {
    background: rgba(239,68,68,.10);
    color: #991b1b;
}

.custom-alert-danger .custom-alert-icon {
    background: rgba(239,68,68,.15);
    color: #ef4444;
}

@keyframes alertFade {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.app-premium-dropdown {
    position: absolute !important;
    top: 48px !important;
    right: 0 !important;
    z-index: 5000 !important;

    width: min(340px, calc(100vw - 24px));
    max-height: 70vh;
    overflow-y: auto;
}
@media (max-width: 576px) {
    .app-premium-dropdown {
        position: fixed !important;
        top: 72px !important;
        right: 12px !important;
        left: 12px !important;
        width: auto !important;
        max-height: 65vh;
        z-index: 5000 !important;
    }
}
    body {
        padding-top: 76px;
        padding-bottom: 85px;
        background-color: #ffffff;
    }

    /* HEADER PREMIUM */
    .app-premium-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        padding-top: 2px;
        background: transparent;
    }

    .app-premium-header-shell {
        min-height: 64px;
        margin-top: 0;
        padding: 8px 12px;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 10px;
        width: 100%;

        background: rgba(255, 255, 255, 0.78);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);

        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 22px;

        box-shadow:
            0 10px 30px rgba(15, 23, 42, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }

    .app-premium-header-side {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    .app-premium-header-left {
        justify-content: flex-start;
    }

    .app-premium-header-center {
        display: flex;
        justify-content: center;
        align-items: center;
        min-width: 0;
    }

    .app-premium-header-right {
        justify-content: flex-end;
    }

    .app-premium-brand {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: transform 0.18s ease;
        min-width: 0;
        max-width: 100%;
    }

    .app-premium-brand:hover {
        transform: translateY(-1px);
    }

    .app-premium-brand-logo {
        width: 32px;
        height: 32px;
        object-fit: contain;
        flex-shrink: 0;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.06));
    }

    .app-premium-brand-text {
        display: inline-flex;
        align-items: center;
        font-size: 22px;
        font-weight: 900;
        letter-spacing: -1px;
        line-height: 1;
        white-space: nowrap;
    }

    .app-premium-brand-red {
        color: #e65c4f;
    }

    .app-premium-brand-green {
        color: #5fae4e;
    }

    .app-premium-icon-btn {
        width: 42px;
        height: 42px;
        border-radius: 15px;
        background: rgba(248, 250, 252, 0.95);
        border: 1px solid rgba(226, 232, 240, 0.9);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        transition: all 0.2s ease;
    }

    .app-premium-icon-btn i {
        font-size: 1.1rem;
    }

    .app-premium-icon-btn:hover {
        background: #ffffff;
        color: #111827;
        transform: translateY(-1px);
    }

    .app-premium-badge {
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: #ef4444;
        color: white;
        font-size: 0.62rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.25);
    }

    .app-premium-login-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 16px;
        border-radius: 16px;
        text-decoration: none;
        font-weight: 800;
        color: #4f46e5;
        background: #eef2ff;
        border: 1px solid #dbe4ff;
        transition: all 0.2s ease;
    }

    .app-premium-login-btn:hover {
        color: #4338ca;
        background: #e0e7ff;
    }

    .app-premium-dropdown {
        width: 340px;
        max-height: 70vh;
        overflow-y: auto;
        background: rgba(255,255,255,0.98);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }

    .app-premium-dropdown-head {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
    }

    .app-premium-dropdown-item {
        transition: background 0.18s ease;
    }

    .app-premium-dropdown-item:hover {
        background: #f8fafc;
    }

    .app-premium-dropdown-footer {
        background: #f8fafc;
        color: #4f46e5;
    }

    .app-premium-dropdown-footer:hover {
        background: #eef2ff;
        color: #4338ca;
    }

    /* MAIN */
    .main-content {
        padding-top: 0 !important;
    }

    /* SEARCH FORM */
    .search-form {
        margin-top: 0;
        margin-bottom: 8px !important;
    }

    .search-form .row {
        margin-bottom: 0;
    }

    .search-form .input-group {
        min-height: 56px;
        border-radius: 28px !important;
    }

    .search-input {
        font-size: 1rem;
        padding-left: 20px !important;
        padding-right: 12px !important;
    }

    .search-btn {
        min-width: 78px;
        border-radius: 0 !important;
    }

    /* NAVIGATION BASSE */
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

    .fixed-bottom-nav .nav-link {
        color: var(--lb-gray) !important;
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

    .publish-circle {
        width: 50px;
        height: 50px;
        background-color: var(--secondary-emerald) !important;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: -30px;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .publish-circle i {
        color: white !important;
        font-size: 1.3rem !important;
        margin-bottom: 0 !important;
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

    .border-active {
        border: 2px solid var(--primary-indigo) !important;
    }

    /* FOOTER */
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

    /* AUTRES BLOCS */
    .rounded-top-5 {
        border-radius: 2.5rem 2.5rem 0 0 !important;
    }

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

    .explorer-card:hover,
    .explorer-card:active {
        background: #ffffff;
        border-color: #e2e8f0;
        transform: scale(0.98);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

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

    .shadow-indigo {
        box-shadow: 0 8px 15px rgba(79, 70, 229, 0.25);
    }

    .shadow-warning {
        box-shadow: 0 8px 15px rgba(255, 193, 7, 0.25);
    }

    .shadow-success {
        box-shadow: 0 8px 15px rgba(25, 135, 84, 0.25);
    }

    .explorer-content {
        display: flex;
        flex-direction: column;
    }

    .explorer-title {
        color: var(--deep-indigo);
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

    .btn-close-custom:hover {
        background: #e2e8f0;
    }

    /* MOBILE */
    @media (max-width: 576px) {
        body {
            padding-top: 70px;
            padding-bottom: 85px;
        }

        .app-premium-header {
            padding-top: 2px;
        }

        .app-premium-header-shell {
            min-height: 60px;
            margin-top: 0;
            padding: 7px 10px;
            grid-template-columns: 40px 1fr 40px;
            border-radius: 20px;
            gap: 8px;
        }

        .app-premium-brand {
            gap: 6px;
        }

        .app-premium-brand-logo {
            width: 26px;
            height: 26px;
        }

        .app-premium-brand-text {
            font-size: 18px;
            letter-spacing: -0.8px;
        }

        .app-premium-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 13px;
        }

        .app-premium-icon-btn i {
            font-size: 1rem;
        }

        .app-premium-dropdown {
            width: 300px;
        }

        .search-form {
            margin-bottom: 6px !important;
        }

        .search-form .input-group {
            min-height: 54px;
        }

        .search-input {
            font-size: 0.98rem;
        }

        .search-btn {
            min-width: 74px;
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
/* =========================
   ACCORDION DARK MODE FIX
========================= */

[data-theme="dark"] .accordion {
    --bs-accordion-bg: var(--card-bg);
    --bs-accordion-border-color: var(--border-color);
    --bs-accordion-btn-bg: var(--card-bg);
    --bs-accordion-active-bg: var(--bg-secondary);
    --bs-accordion-color: var(--text-primary);
    --bs-accordion-btn-color: var(--text-primary);
    --bs-accordion-active-color: var(--text-primary);
}

/* Item */
[data-theme="dark"] .accordion-item {
    background: var(--card-bg) !important;
    border-color: var(--border-color) !important;
}

/* Header bouton */
[data-theme="dark"] .accordion-button {
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    box-shadow: none !important;
}

/* Bouton ouvert */
[data-theme="dark"] .accordion-button:not(.collapsed) {
    background: var(--bg-secondary) !important;
    color: var(--text-primary) !important;
}

/* Corps */
[data-theme="dark"] .accordion-body {
    background: var(--card-bg) !important;
    color: var(--text-secondary) !important;
}

/* Zone collapse */
[data-theme="dark"] .accordion-collapse {
    background: var(--card-bg) !important;
}

/* Flèche Bootstrap */
[data-theme="dark"] .accordion-button::after {
    filter: brightness(0) invert(1);
}

/* Hover */
[data-theme="dark"] .accordion-button:hover {
    background: var(--bg-secondary) !important;
}

/* Liens */
[data-theme="dark"] .accordion a {
    color: #93c5fd !important;
}

/* Strong */
[data-theme="dark"] .accordion strong {
    color: var(--text-primary) !important;
}

/* Listes */
[data-theme="dark"] .accordion li {
    color: var(--text-secondary) !important;
}
/* =========================
   OFFCANVAS EXPLORER
========================= */

.offcanvas {
    background: var(--card-bg) !important;
    color: var(--text-primary);
    border-top: 1px solid var(--border-color);
}

/* Header */
.offcanvas-header {
    border-bottom: 1px solid var(--border-color);
}

/* Drag handle */
.drag-handle-container {
    display: flex;
    justify-content: center;
    padding: 12px 0 8px;
}

.drag-handle {
    width: 52px;
    height: 5px;
    border-radius: 999px;
    background: var(--border-color);
}

/* Titre */
.offcanvas-title {
    color: var(--text-primary) !important;
    font-weight: 800;
}

/* Texte secondaire */
.offcanvas .text-muted {
    color: var(--text-secondary) !important;
}

/* Bouton fermeture */
.btn-close-custom {
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 12px;
    background: var(--bg-secondary);
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .2s ease;
}

.btn-close-custom:hover {
    background: rgba(79,70,229,0.12);
    transform: rotate(90deg);
}

/* Grid */
.explorer-grid {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* Cards */
.explorer-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px;
    border-radius: 20px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    text-decoration: none;
    transition:
        transform .25s ease,
        background .25s ease,
        border-color .25s ease,
        box-shadow .25s ease;
}

.explorer-card:hover {
    transform: translateY(-3px);
    background: rgba(79,70,229,0.06);
    border-color: rgba(79,70,229,0.25);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

/* Icône */
.explorer-icon-wrapper {
    width: 56px;
    height: 56px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

/* Couleurs */
.bg-indigo-main {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
}

.bg-warning {
    background: linear-gradient(135deg, #f59e0b, #fbbf24) !important;
}

.bg-success {
    background: linear-gradient(135deg, #10b981, #34d399) !important;
}

/* Ombres */
.shadow-indigo {
    box-shadow: 0 10px 25px rgba(79,70,229,0.25);
}

.shadow-warning {
    box-shadow: 0 10px 25px rgba(245,158,11,0.25);
}

.shadow-success {
    box-shadow: 0 10px 25px rgba(16,185,129,0.25);
}

/* Content */
.explorer-content {
    display: flex;
    flex-direction: column;
    flex: 1;
}

.explorer-title {
    color: var(--text-primary);
    font-weight: 700;
    font-size: 1rem;
}

.explorer-desc {
    color: var(--text-secondary);
    font-size: .85rem;
    margin-top: 2px;
}

/* Arrow */
.explorer-arrow {
    color: var(--text-secondary);
    font-size: 1rem;
    transition: transform .2s ease;
}

.explorer-card:hover .explorer-arrow {
    transform: translateX(4px);
    color: var(--primary-indigo);
}

/* =========================
   DARK MODE
========================= */

[data-theme="dark"] .offcanvas {
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
}

[data-theme="dark"] .explorer-card {
    background: #162033 !important;
    border-color: #253247 !important;
}

[data-theme="dark"] .explorer-card:hover {
    background: #1d2940 !important;
}

[data-theme="dark"] .btn-close-custom {
    background: #1f2937 !important;
    color: #f8fafc !important;
}

[data-theme="dark"] .drag-handle {
    background: #475569 !important;
}
</style>
   <title><?php echo $__env->yieldContent('title', 'L\'okazcoin - Le coin des bonnes affaires'); ?></title>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="d-flex flex-column min-vh-100">
<header class="app-premium-header fixed-top">
  <div class="container-fluid px-3 px-md-4">
        <div class="app-premium-header-shell">

            
            <div class="app-premium-header-side app-premium-header-left">
               <button id="theme-toggle"
        class="app-premium-icon-btn border-0">
    <i class="bi bi-moon-stars-fill"></i>
</button>
            </div>

            
            <div class="app-premium-header-center">
                <a href="<?php echo e(url('/')); ?>" class="app-premium-brand">
                    <img src="<?php echo e(asset('assets/images/1.png')); ?>" alt="L'OkazDuCoin" class="app-premium-brand-logo">

                    <span class="app-premium-brand-text">
                        <span class="app-premium-brand-red">L'OkazD</span><span class="app-premium-brand-green">uCoin</span>
                    </span>
                </a>
            </div>

           
<div class="app-premium-header-side app-premium-header-right">
    <?php if(auth()->guard()->check()): ?>
        <div class="dropdown">
            <a class="app-premium-icon-btn position-relative"
               href="#"
               role="button"
               data-bs-toggle="dropdown"
               aria-expanded="false">
                <i class="bi bi-bell-fill"></i>

                <?php if($notificationCount > 0): ?>
                    <span class="app-premium-badge position-absolute top-0 start-100 translate-middle">
                        <?php echo e($notificationCount > 99 ? '99+' : $notificationCount); ?>

                    </span>
                <?php endif; ?>
            </a>

            <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-0 mt-2 app-premium-dropdown">
                <div class="dropdown-header text-white rounded-top-4 py-3 px-4 app-premium-dropdown-head">
                    <h6 class="mb-0 fw-bold">Notifications</h6>
                    <small><?php echo e($notificationCount); ?> non lue<?php echo e($notificationCount > 1 ? 's' : ''); ?></small>
                </div>

                <?php $__empty_1 = true; $__currentLoopData = $navbarNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $icon = 'bi bi-info-circle';
                        $message = 'Nouvelle notification';
                        $bgColor = 'bg-primary-subtle text-primary';
                        $data = $notification->data;

                        if ($notification->type === 'App\Notifications\MessageReceived') {
                            if (($data['type'] ?? null) === 'article_message') {
                                $icon = 'bi bi-chat-left-text';
                                $bgColor = 'bg-info-subtle text-info';
                                $message = 'De ' . ($data['sender_name'] ?? 'Inconnu') . ' – article : ' . ($data['article_name'] ?? 'N/A');
                            } elseif (($data['type'] ?? null) === 'echange_message') {
                                $icon = 'bi bi-arrow-left-right';
                                $bgColor = 'bg-warning-subtle text-warning';
                                $message = 'De ' . ($data['sender_name'] ?? 'Inconnu') . ' – échange : ' . ($data['echange_name'] ?? 'N/A');
                            } else {
                                $icon = 'bi bi-envelope';
                                $bgColor = 'bg-secondary-subtle text-secondary';
                                $message = 'De ' . ($data['sender_name'] ?? 'Inconnu') . ' – nouveau message';
                            }
                        } elseif ($notification->type === 'App\Notifications\NewDisputeNotification') {
                            $icon = 'bi bi-exclamation-triangle-fill';
                            $bgColor = 'bg-danger-subtle text-danger';
                            $message = 'Nouveau litige créé';
                        } elseif ($notification->type === 'App\Notifications\DisputeResolvedNotification') {
                            $icon = 'bi bi-check-circle-fill';
                            $bgColor = 'bg-success-subtle text-success';
                            $message = 'Litige résolu';
                        }
                    ?>

                    <a href="<?php echo e(route('notifications.read', $notification->id)); ?>"
                       class="dropdown-item d-flex align-items-start gap-3 py-3 border-bottom app-premium-dropdown-item">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center <?php echo e($bgColor); ?>" style="width: 40px; height: 40px;">
                                <i class="<?php echo e($icon); ?> fs-5"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-1 small fw-medium text-dark"><?php echo e($message); ?></p>
                            <small class="text-muted"><?php echo e($notification->created_at->diffForHumans()); ?></small>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="dropdown-item text-center py-5 text-muted">
                        <i class="bi bi-bell-slash fs-2 mb-3 d-block opacity-50"></i>
                        <p class="mb-0">Aucune notification</p>
                    </div>
                <?php endif; ?>

                <a href="<?php echo e(route('notifications.index')); ?>"
                   class="dropdown-item text-center py-3 fw-bold small app-premium-dropdown-footer">
                    Voir toutes les notifications
                </a>
            </div>
        </div>
    <?php endif; ?>

    <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('login')); ?>" class="app-premium-login-btn">
            Connexion
        </a>
    <?php endif; ?>
</div>
        </div>
    </div>
</header>

<!-- Contenu principal -->
<main class="main-content flex-grow-1">
    <div class="container-fluid px-0">

        <?php if(
            session('success') ||
            session('info') ||
            session('warning') ||
            session('error') ||
            $errors->any()
        ): ?>

            <div class="alerts-wrapper mt-3 px-3">

                
                <?php if(session('success')): ?>
                    <div class="custom-alert custom-alert-success alert alert-dismissible fade show">
                        <div class="custom-alert-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <div class="custom-alert-content">
                            <div class="custom-alert-title">Succès</div>
                            <div><?php echo e(session('success')); ?></div>
                        </div>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                
                <?php if(session('info')): ?>
                    <div class="custom-alert custom-alert-info alert alert-dismissible fade show">
                        <div class="custom-alert-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>

                        <div class="custom-alert-content">
                            <div class="custom-alert-title">Information</div>
                            <div><?php echo e(session('info')); ?></div>
                        </div>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                
                <?php if(session('warning')): ?>
                    <div class="custom-alert custom-alert-warning alert alert-dismissible fade show">
                        <div class="custom-alert-icon">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>

                        <div class="custom-alert-content">
                            <div class="custom-alert-title">Attention</div>
                            <div><?php echo e(session('warning')); ?></div>
                        </div>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                
                <?php if(session('error')): ?>
                    <div class="custom-alert custom-alert-danger alert alert-dismissible fade show">
                        <div class="custom-alert-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <div class="custom-alert-content">
                            <div class="custom-alert-title">Erreur</div>
                            <div><?php echo e(session('error')); ?></div>
                        </div>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                
                <?php if($errors->any()): ?>

                    <?php
                        $filteredErrors = collect($errors->all())->filter(function ($error) {
                            $error = strtolower($error);

                            return !str_contains($error, 'mot de passe')
                                && !str_contains($error, 'password');
                        });
                    ?>

                    <?php if($filteredErrors->count()): ?>

                        <div class="custom-alert custom-alert-danger alert alert-dismissible fade show">

                            <div class="custom-alert-icon">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>

                            <div class="custom-alert-content">
                                <div class="custom-alert-title">
                                    Veuillez corriger les erreurs suivantes
                                </div>

                                <ul class="custom-alert-list mb-0">
                                    <?php $__currentLoopData = $filteredErrors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert"></button>
                        </div>

                    <?php endif; ?>
                <?php endif; ?>

            </div>

        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>

    </div>
</main>
<nav class="fixed-bottom-nav d-flex justify-content-around align-items-center shadow-lg">
    
    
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
    <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#publishChoiceModal">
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
        
        <i class="bi bi-bag-fill text-white"></i> 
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
        
        <i class="bi bi-arrow-left-right text-white"></i>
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
    </div>
</nav>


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

<div class="modal fade" id="publishChoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 28px; border: none;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0 text-center">
                <h2 class="fw-bold mb-2" style="color: #2D3436;">Que souhaitez-vous faire ?</h2>
                <p class="text-muted mb-4">Choisissez le mode de partage qui vous convient.</p>

                <div class="row g-3">
                    
                    <div class="col-md-4">
                        <a href="<?php echo e(route('articles.create')); ?>" class="card-choice-modal sale">
                            <div class="icon-box-modal">
                                <i class="bi bi-cart-plus"></i>
                            </div>
                            <h5 class="fw-bold mb-1">Vendre</h5>
                            <p class="small text-muted mb-0">Vendez vos objets</p>
                        </a>
                    </div>

                    
                    <div class="col-md-4">
                        <a href="<?php echo e(route('echanges.create')); ?>" class="card-choice-modal troc">
                            <div class="icon-box-modal">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <h5 class="fw-bold mb-1">Troc</h5>
                            <p class="small text-muted mb-0">Échangez vos biens</p>
                        </a>
                    </div>

                    
                    <div class="col-md-4">
                        <a href="<?php echo e(route('donations.create')); ?>" class="card-choice-modal gift">
                            <div class="icon-box-modal">
                                <i class="bi bi-gift-fill"></i>
                            </div>
                            <h5 class="fw-bold mb-1">Donner</h5>
                            <p class="small text-muted mb-0">Offrez un objet</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal" style="border-radius: 50px;">Annuler</button>
            </div>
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
.explorer-icon-wrapper i {
    color: #ffffff !important; /* Force l'icône en blanc */
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Assure-toi que le wrapper a bien un fond visible */
.bg-indigo-main {
    background-color: var(--primary-indigo, #1e1b4b) !important;
}
/* --- Style Premium pour la Modal de Publication --- */

/* Fond de la carte */
.card-choice-modal {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 30px 20px;
    background: #ffffff;
    border-radius: 24px;
    text-decoration: none !important;
    color: #2D3436 !important;
    border: 1px solid rgba(0,0,0,0.05); /* Bordure très fine */
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    height: 100%;
    position: relative;
    overflow: hidden;
}

/* Effet au survol de la carte */
.card-choice-modal:hover {
    transform: translateY(-8px);
    background: #ffffff;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

/* Style des Icônes */
.icon-box-modal {
    width: 64px;
    height: 64px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    font-size: 1.8rem;
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
}

/* Animation de l'icône au survol */
.card-choice-modal:hover .icon-box-modal {
    transform: scale(1.1) rotate(5deg);
}

/* Titres et Textes */
.card-choice-modal h5 {
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 6px;
    transition: color 0.3s ease;
}

.card-choice-modal p {
    font-size: 0.85rem;
    line-height: 1.4;
    color: #636E72 !important;
}

/* --- Variantes de Couleurs (Modernisées) --- */

/* VENTE - Bleu Électrique */
.card-choice-modal.sale .icon-box-modal {
    background: linear-gradient(135deg, rgba(52, 152, 219, 0.15) 0%, rgba(52, 152, 219, 0.05) 100%);
    color: #3498DB;
}
.card-choice-modal.sale:hover {
    border-color: rgba(52, 152, 219, 0.3);
}
.card-choice-modal.sale:hover h5 { color: #3498DB; }

/* TROC - Orange Sunset */
.card-choice-modal.troc .icon-box-modal {
    background: linear-gradient(135deg, rgba(230, 126, 34, 0.15) 0%, rgba(230, 126, 34, 0.05) 100%);
    color: #E67E22;
}
.card-choice-modal.troc:hover {
    border-color: rgba(230, 126, 34, 0.3);
}
.card-choice-modal.troc:hover h5 { color: #E67E22; }

/* DON - Vert Émeraude */
.card-choice-modal.gift .icon-box-modal {
    background: linear-gradient(135deg, rgba(46, 204, 113, 0.15) 0%, rgba(46, 204, 113, 0.05) 100%);
    color: #2ECC71;
}
.card-choice-modal.gift:hover {
    border-color: rgba(46, 204, 113, 0.3);
}
.card-choice-modal.gift:hover h5 { color: #2ECC71; }

/* --- Style de la Modal elle-même --- */
#publishChoiceModal .modal-content {
    background: #FDFDFD;
    padding: 10px;
}

#publishChoiceModal .btn-close {
    background-color: #f1f2f6;
    padding: 10px;
    border-radius: 50%;
    opacity: 0.8;
    transition: 0.2s;
}

#publishChoiceModal .btn-close:hover {
    opacity: 1;
    background-color: #dfe4ea;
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

<!-- 🧱 Dépendances principales -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" 
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" 
        crossorigin="anonymous"></script>

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js" crossorigin="anonymous"></script>

<!-- ✅ Bootstrap 5 (bundle = avec Popper intégré, à charger une seule fois) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
        crossorigin="anonymous"></script>

<!-- 🌍 Librairies UI & effets -->
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="<?php echo e(asset('assets/js/scrollreveal.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="<?php echo e(asset('assets/js/jquery.counterup.min.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- 🗺️ Cartes -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- ⚙️ Tes scripts internes -->
<script src="<?php echo e(asset('assets/js/accordions.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/datepicker.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/imgfix.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/lightbox.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/custom.js')); ?>"></script>
<script src="<?php echo e(asset('assets/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<!-- 📊 Dashboard Bootstrap Admin -->
<script src="https://cdn.jsdelivr.net/gh/BlackrockDigital/startbootstrap-sb-admin-2@master/js/sb-admin-2.min.js"></script>

<!-- ⚡ Alpine.js (asynchrone pour ne pas bloquer) -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- 🚪 Script de confirmation de déconnexion -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
    const logoutForm = document.getElementById('logout-form');
    if (confirmLogoutBtn && logoutForm) {
        confirmLogoutBtn.addEventListener('click', function (e) {
            e.preventDefault();
            logoutForm.submit();
        });
    }
});
</script>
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
</script>
<script>
// Gère tous les boutons "J’ai bien reçu/remis l’article"
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (!form.matches('form[action*="handover.confirm-delivery"]')) return;

    e.preventDefault();

    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Validation...';

    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Redirection fluide vers la conversation
            window.location.href = data.redirect_url || window.location.href;
        } else {
            alert(data.message || 'Une erreur est survenue.');
            btn.disabled = false;
            btn.innerHTML = 'J’ai bien reçu / remis l’article';
        }
    })
    .catch(() => {
        alert('Erreur réseau.');
        btn.disabled = false;
        btn.innerHTML = 'J’ai bien reçu / remis l’article';
    });
});
</script>
<!-- 🗺️ Initialisation Google Maps -->
<script>
function initMap() {
    const defaultLocation = { lat: 48.8566, lng: 2.3522 };
    const mapElement = document.getElementById("map");

    if (!mapElement) {
        console.error("Erreur: L'élément HTML avec l'ID 'map' est introuvable.");
        return;
    }

    const map = new google.maps.Map(mapElement, {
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
                    icon: { url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png" }
                });
            },
            () => console.log("Géolocalisation refusée ou indisponible.")
        );
    } else {
        console.log("Votre navigateur ne supporte pas la géolocalisation.");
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
<script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"></script>

<!-- 🍪 Scripts soumis au consentement cookies -->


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
        !function(f,b,e,v,n,t,s){
            if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)
        }(window, document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', 'YOUR_PIXEL_ID');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
             src="https://www.facebook.com/tr?id=YOUR_PIXEL_ID&ev=PageView&noscript=1"/>
    </noscript>
<?php endif; ?>

<?php echo $__env->yieldPushContent('scripts'); ?>

    <?php echo Whitecube\LaravelCookieConsent\Facades\Cookies::renderView(); ?> 
</body>
</html><?php /**PATH C:\xampp\projet-l11\resources\views/layouts/app2.blade.php ENDPATH**/ ?>