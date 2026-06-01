<!DOCTYPE html>
<html lang="fr">
<head>
    <?php echo Whitecube\LaravelCookieConsent\Facades\Cookies::renderScripts(); ?>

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
    <meta name="robots" content="index,follow">

    <title><?php echo e($metaTitle); ?></title>

    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e($defaultImage); ?>">
    <link rel="shortcut icon" href="<?php echo e($defaultImage); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e($defaultImage); ?>">

    <meta property="og:locale" content="fr_FR">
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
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
 


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <link href="<?php echo e(asset('css/sb-admin-2.min.css')); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
/* =============================================
   1. VARIABLES GLOBALES
   ============================================= */
:root {
    --indigo-main:  #5fae4e;
    --indigo-soft:  #eef2ff;
    --indigo-night: #1e1b4b;
    --emerald:      #e65c4f;
    --gray-slate:   #64748b;
    --light-bg:     #ffffff;
}

/* =============================================
   2. UTILITAIRES
   ============================================= */
.fw-600 { font-weight: 600; }
.fw-700 { font-weight: 700; }
.fw-800 { font-weight: 800; }

.text-primary-indigo  { color: var(--indigo-main)  !important; }
.text-indigo-night    { color: var(--indigo-night) !important; }
.bg-indigo-main       { background-color: var(--indigo-main)  !important; }
.bg-soft-indigo       { background-color: var(--indigo-soft)  !important; color: var(--indigo-main) !important; }
.btn-white            { background: white; color: var(--indigo-night); }
.accent-indigo        { accent-color: var(--indigo-main); }
.rounded-top-5        { border-radius: 2.5rem 2.5rem 0 0 !important; }

/* =============================================
   3. BOUTONS
   ============================================= */
.main-button-styled {
    background-color: var(--indigo-main);
    border-color:     var(--indigo-main);
    color: #fff;
    font-weight: 600;
    padding: 12px 30px;
    border-radius: 30px;
    transition: background-color 0.2s, transform 0.2s;
}
.main-button-styled:hover { transform: scale(1.05); }

.btn-voir-tout {
    margin-left: auto;
    white-space: nowrap;
    background: white;
    color: var(--indigo-main);
    border: 1.5px solid #c7d2fe;
    border-radius: 50px;
    padding: 5px 14px;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 2px 6px rgba(79,70,229,0.08);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
}
.btn-voir-tout:hover {
    background: var(--indigo-main);
    color: white;
    border-color: var(--indigo-main);
    box-shadow: 0 4px 12px rgba(79,70,229,0.2);
}

/* =============================================
   4. NAVIGATION BAS D'ÉCRAN
   ============================================= */
.fixed-bottom-nav {
    position: fixed;
    bottom: 0; left: 0;
    width: 100%;
    height: 75px;
    z-index: 1040;
    background-color: var(--light-bg);
    box-shadow: 0 -4px 15px rgba(30,27,75,0.08);
    border-top: 1px solid #f1f5f9;
    padding: 10px 0;
    display: flex;
    justify-content: space-around;
}

.fixed-bottom-nav .nav-item { flex: 1; text-align: center; }

.fixed-bottom-nav .nav-link {
    color: var(--gray-slate) !important;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: all 0.2s ease;
}
.fixed-bottom-nav .nav-link i    { font-size: 1.3rem; margin-bottom: 2px; }
.fixed-bottom-nav .nav-link:hover,
.fixed-bottom-nav .nav-link.active {
    color: var(--indigo-main) !important;
    transform: translateY(-2px);
}

.nav-label   { font-size: 0.7rem; font-weight: 600; display: block; }

/* Bouton publier (cercle émeraude flottant) */
.publish-circle {
    width: 50px; height: 50px;
    background-color: var(--emerald) !important;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: -30px;
    border: 4px solid white;
    box-shadow: 0 4px 12px rgba(16,185,129,0.3);
    transition: transform 0.3s cubic-bezier(0.175,0.885,0.32,1.275);
}
.publish-circle i      { color: white !important; font-size: 1.3rem !important; margin-bottom: 0 !important; }
.publish-circle:hover  { transform: scale(1.1) rotate(90deg); }
.publish-label         { color: var(--emerald) !important; font-size: 0.7rem; font-weight: 700; margin-top: 4px; display: block; }
.border-active         { border: 2px solid var(--indigo-main) !important; }

body { padding-bottom: 70px; }

/* =============================================
   5. CARDS & TRANSITIONS
   ============================================= */
.transition-hover {
    transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
}
.transition-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px -5px rgba(79,70,229,0.2) !important;
}

.shadow-indigo-sm { box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06); }
.shadow-indigo    { box-shadow: 0 8px 15px rgba(79,70,229,0.25); }
.shadow-warning   { box-shadow: 0 8px 15px rgba(255,193,7,0.25); }
.shadow-success   { box-shadow: 0 8px 15px rgba(25,135,84,0.25); }

/* =============================================
   6. EXPLORER (Drawer / Bottom Sheet)
   ============================================= */
.drag-handle-container { padding: 12px 0; display: flex; justify-content: center; }
.drag-handle           { width: 45px; height: 5px; background: #e2e8f0; border-radius: 10px; }

.explorer-grid { display: flex; flex-direction: column; gap: 12px; }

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
    background: white;
    border-color: #e2e8f0;
    transform: scale(0.98);
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}

.explorer-icon-wrapper {
    width: 52px; height: 52px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
    margin-right: 16px;
    flex-shrink: 0;
}

.explorer-content { display: flex; flex-direction: column; }
.explorer-title   { color: var(--indigo-night); font-weight: 700; font-size: 1.1rem; line-height: 1.2; }
.explorer-desc    { color: var(--gray-slate); font-size: 0.85rem; }
.explorer-arrow   { margin-left: auto; color: #cbd5e1; font-size: 1.2rem; }

.btn-close-custom {
    border: none;
    background: #f1f5f9;
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-slate);
    font-size: 0.8rem;
    transition: all 0.2s;
}
.btn-close-custom:hover { background: #e2e8f0; }

/* =============================================
   7. CATÉGORIES (Section Swiper)
   ============================================= */
/* === ONGLETS CATÉGORIES (Swiper horizontal) === */
.swiperCategoryTabs {
    padding: 4px 0 8px !important;
}

.category-tab-slide {
    width: auto !important;
    flex-shrink: 0 !important;
}

.category-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    background: #f1f5f9;
    border: 2px solid transparent;
    border-radius: 50px;
    padding: 7px 14px;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--gray-slate);
    cursor: pointer;
    transition: all 0.2s ease;
}

.category-tab-btn:hover {
    background: var(--indigo-soft);
    color: var(--indigo-main);
    border-color: #c7d2fe;
}

.category-tab-btn.active {
    background: var(--indigo-main);
    color: white;
    border-color: var(--indigo-main);
    box-shadow: 0 4px 12px rgba(79,70,229,0.25);
}

.category-tab-btn i {
    font-size: 0.9rem;
}

/* Smooth scroll vers la section */
.category-section {
    scroll-margin-top: 80px;
}

/* =============================================
   8. MAP
   ============================================= */
#map-container { margin-top: 2rem; }
#map {
    height: 400px; width: 100%;
    border-radius: 0 0 0.75rem 0.75rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* =============================================
   9. FOOTER
   ============================================= */
.site-footer {
    background-color: var(--indigo-main);
    color: #fff;
    padding: 20px 0;
    margin-top: auto;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}
.site-footer .logo img  { max-height: 40px; }
.site-footer ul li      { margin-bottom: 0.5rem; }
.site-footer h6         { letter-spacing: 0.05rem; }
.site-footer a:hover    { color: #007782 !important; text-decoration: underline !important; }

/* =============================================
   10. COOKIE BANNER
   ============================================= */
#cookie-consent-banner {
    background-color: #ffffff !important;
    border-top: 3px solid var(--indigo-main) !important;
    box-shadow: 0 -5px 15px rgba(0,0,0,0.1) !important;
    padding: 20px !important;
    font-family: 'Poppins', sans-serif !important;
}
#cookie-consent-banner p      { color: #333 !important; font-size: 0.9rem !important; line-height: 1.5 !important; }
#cookie-consent-banner .btn-accept {
    background-color: var(--indigo-main) !important;
    color: white !important;
    border-radius: 50px !important;
    padding: 8px 25px !important;
    border: none !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
}
#cookie-consent-banner .btn-accept:hover { transform: translateY(-2px); }
#cookie-consent-banner .btn-settings {
    background-color: transparent !important;
    color: #757575 !important;
    text-decoration: underline !important;
    font-size: 0.8rem !important;
    border: none !important;
    margin-right: 15px !important;
}

/* =============================================
   11. DIVERS
   ============================================= */
.custom-arrow-icon {
    font-size: 2rem;
    border: 2px solid var(--indigo-main);
    padding: 5px;
    border-radius: 5px;
}
.back-arrow-link { color: var(--indigo-main); text-decoration: none; }
#latest-articles-section,
#latest-articles-section .py-4 {
    padding-left: 0 !important;
    padding-right: 0 !important;
}

.container-fluid {
    padding-left: 0 !important;
    padding-right: 0 !important;
}

.row {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* Swiper annonces — colle au bord gauche */
.swiperAnnonces-0,
[class*="swiperAnnonces-"] {
    margin-left: 0 !important;
    padding-left: 0 !important;
}

.swiper-slide:first-child {
    padding-left: 0 !important;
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

    background: linear-gradient(
        90deg,
        #e65c4f 0%,
        #e65c4f 50%,
        #5fae4e 50%,
        #5fae4e 100%
    );

    position: relative;
    overflow: hidden;
    border-radius: 0 0 30px 30px;
}

/* effet premium */
.hero-modern::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 80% 20%,
        rgba(255,255,255,0.15),
        transparent 40%);
}

/* contenu */
.hero-content {
    max-width: 600px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 2;
}

/* bouton dark mode */
.hero-theme-toggle {
    position: absolute;
    top: 18px;
    left: 18px;

    width: 42px;
    height: 42px;

    border-radius: 14px;

    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(12px);

    display: flex;
    align-items: center;
    justify-content: center;

    color: white;
    font-size: 1.1rem;

    z-index: 5;

    transition:
        transform .2s ease,
        background .25s ease,
        box-shadow .25s ease;
}

.hero-theme-toggle:hover {
    transform: translateY(-2px) scale(1.04);

    background: rgba(255,255,255,0.28);

    box-shadow:
        0 10px 25px rgba(0,0,0,0.15);
}

.hero-theme-toggle:active {
    transform: scale(0.94);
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

/* mobile */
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

    .hero-theme-toggle {
        width: 38px;
        height: 38px;
        top: 14px;
        left: 14px;
        border-radius: 12px;
        font-size: 1rem;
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

</head>
<body>



<div id="preloader">
    <div class="jumper"></div>
</div>


<div id="top" class="hero-modern">

    <!-- Bouton dark mode -->
    <button id="theme-toggle"
            class="hero-theme-toggle border-0">
        <i class="bi bi-moon-stars-fill"></i>
    </button>

    <div class="hero-content">
        <h1 class="hero-title">L'OkazDuCoin</h1>
        <p class="hero-subtitle">Le coin des bonnes affaires</p>
    </div>

</div>

<section class="section" id="latest-articles-section">
    <?php
        use App\Models\Article;
        use App\Models\Echange;
        use App\Models\Donation;

        $articles  = Article::with(['photos','category','city','user'])->available()->latest()->get();
        $echanges  = Echange::with(['photos','category','city','user'])->available()->latest()->get();
        $donations = Donation::with(['photos','category','city','user'])->available()->latest()->get();

        $carouselItems   = $articles->concat($echanges)->concat($donations)->sortByDesc('created_at');
        $groupedAnnonces = $carouselItems->groupBy(fn($item) => $item->category->name ?? 'Autres');

        $categoryIcons = [
            'Mode & Accessoires'        => 'bi bi-shirt',
            'Électronique'              => 'bi bi-phone',
            'Informatique & High-Tech'  => 'bi bi-laptop',
            'Cuisine & Art de la table' => 'bi bi-cup-straw',
            'Santé & Bien-être'         => 'bi bi-heart-pulse',
            'Beauté & Cosmétique'       => 'bi bi-stars',
            'Voyage & Loisirs'          => 'bi bi-umbrella',
            'Finance & Investissements' => 'bi bi-piggy-bank',
            'Immobilier'                => 'bi bi-building',
            'Automobile & Motos'        => 'bi bi-car-front',
            'Divertissement'            => 'bi bi-tv',
            'Meubles'                   => 'bi bi-lamp',
            'Éducation & Formations'    => 'bi bi-book',
            'Bricolage & Outillage'     => 'bi bi-tools',
            'Jeux vidéo & Gaming'       => 'bi bi-controller',
            'Jardinage & Paysagisme'    => 'bi bi-tree',
            'Musique & Instruments'     => 'bi bi-music-note',
            'Animaux & Animalerie'      => 'bi bi-bug',
            'Service & Prestation'      => 'bi bi-briefcase',
            'Sport & Fitness'           => 'bi bi-basketball',
            'Maison & Déco'             => 'bi bi-house',
            'Entreprise & B2B'          => 'bi bi-building',
            'Art & Design'              => 'bi bi-palette',
            'Enfants & Périculture'     => 'bi bi-emoji-smile',
            'Autres'                    => 'bi bi-grid-fill',
        ];
    ?>

<div class="py-4 ps-0 pe-2">

        
        <div class="swiper swiperCategoryTabs mb-4">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $groupedAnnonces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryName => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $iconClass = $categoryIcons[$categoryName] ?? 'bi bi-grid-fill'; ?>
                    <div class="swiper-slide category-tab-slide">
                        <button class="category-tab-btn" data-target="cat-<?php echo e($loop->index); ?>">
                            <i class="<?php echo e($iconClass); ?>"></i>
                            <span><?php echo e($categoryName); ?></span>
                        </button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <?php $__currentLoopData = $groupedAnnonces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryName => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $iconClass = $categoryIcons[$categoryName] ?? 'bi bi-grid-fill'; ?>

            <div class="category-section mb-5" id="cat-<?php echo e($loop->index); ?>">

                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0 text-indigo-night d-flex align-items-center gap-2">
                        <i class="<?php echo e($iconClass); ?> text-primary icon-cat"></i>
                        <?php echo e($categoryName); ?>

                    </h4>
                    <a href="<?php echo e(route('explorer.category', ['categoryName' => $categoryName])); ?>"
                       class="btn-voir-tout">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                
                <div class="swiper swiperAnnonces-<?php echo e($loop->index); ?>">
                    <div class="swiper-wrapper">
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide">
                                <?php echo $__env->make('partials.annonce-card', ['article' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
              
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</section>

        </div>
    </div>
</div>


<nav class="fixed-bottom-nav d-flex justify-content-around align-items-center shadow-lg">

    
    <div class="nav-item">
        <a href="<?php echo e(route('articles.index')); ?>"
           class="nav-link <?php echo e(request()->routeIs('articles.index') ? 'active' : ''); ?>">
            <i class="fas fa-home"></i>
            <span class="nav-label">Accueil</span>
        </a>
    </div>

    
    <div class="nav-item">
        <a href="#" class="nav-link <?php echo e(request()->routeIs('echanges.*') ? 'active' : ''); ?>"
           data-bs-toggle="offcanvas" data-bs-target="#explorerMenu">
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
        <a href="<?php echo e(route('messages.index')); ?>"
           class="nav-link <?php echo e(request()->routeIs('messages.*') ? 'active' : ''); ?>">
            <div class="position-relative d-inline-block">
                <i class="bi bi-chat-dots-fill"></i>
                <?php if(isset($navbarNotifications) && $navbarNotifications->count() > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                          style="background-color: var(--indigo-main); font-size: 0.6rem;">
                        <?php echo e($navbarNotifications->count()); ?>

                    </span>
                <?php endif; ?>
            </div>
            <span class="nav-label">Messages</span>
        </a>
    </div>

    
    <div class="nav-item">
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('users.show', Auth::id())); ?>"
               class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                <img src="<?php echo e(auth()->user()->avatar
                        ? asset('storage/avatars/'.auth()->user()->avatar)
                        : asset('img/undraw_profile.svg')); ?>"
                     class="rounded-circle <?php echo e(request()->routeIs('users.*') ? 'border-active' : ''); ?>"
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


<div class="offcanvas offcanvas-bottom rounded-top-5 border-0 shadow-lg"
     tabindex="-1" id="explorerMenu" style="height: auto;">

    <div class="drag-handle-container">
        <div class="drag-handle"></div>
    </div>

    <div class="offcanvas-header px-4 pt-0 pb-3">
        <div>
            <h5 class="offcanvas-title fw-800 mb-1"
                style="color: var(--indigo-night); font-size: 1.4rem;">Explorer</h5>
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
                <i class="bi bi-chevron-right explorer-arrow"></i>
            </a>

            <a href="<?php echo e(route('echanges.index')); ?>" class="explorer-card">
                <div class="explorer-icon-wrapper bg-warning shadow-warning">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <div class="explorer-content">
                    <span class="explorer-title">Troc / Échanges</span>
                    <span class="explorer-desc">Donnez une seconde vie</span>
                </div>
                <i class="bi bi-chevron-right explorer-arrow"></i>
            </a>

            <a href="<?php echo e(route('donations.index')); ?>" class="explorer-card">
                <div class="explorer-icon-wrapper bg-success shadow-success">
                    <i class="bi bi-heart-fill"></i>
                </div>
                <div class="explorer-content">
                    <span class="explorer-title">Dons</span>
                    <span class="explorer-desc">Générosité partagée</span>
                </div>
                <i class="bi bi-chevron-right explorer-arrow"></i>
            </a>

        </div>
    </div>
</div>


<footer class="site-footer bg-white border-top pt-5 pb-3">
    <div class="container">
        <div class="row g-4">

            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3 text-dark">L'OkazDuCoin</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo e(route('qsn')); ?>"       class="text-muted text-decoration-none small">Qui sommes-nous ?</a></li>
                    <li><a href="<?php echo e(route('cdc')); ?>"       class="text-muted text-decoration-none small">Charte de bonne conduite</a></li>
                    <li><a href="<?php echo e(route('durabilite')); ?>" class="text-muted text-decoration-none small">Développement durable</a></li>
                    <li><a href="<?php echo e(route('presse')); ?>"    class="text-muted text-decoration-none small">Presse</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3 text-dark">Aide & Support</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo e(route('help.center')); ?>" class="text-muted text-decoration-none small">Centre d'aide</a></li>
                    <li><a href="<?php echo e(route('faq')); ?>"         class="text-muted text-decoration-none small">FAQ</a></li>
                    <li><a href="<?php echo e(route('support.coffee')); ?>" class="text-muted text-decoration-none small">Soutenir l'équipe</a></li>
                    <li><a href="<?php echo e(route('cgv')); ?>"         class="text-muted text-decoration-none small">Conditions de Vente</a></li>
                    <li><a href="<?php echo e(route('cgtd')); ?>"        class="text-muted text-decoration-none small">Échanges et Dons</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3 text-dark">Communauté</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo e(route('forum')); ?>"    class="text-muted text-decoration-none small">Forum</a></li>
                    <li><a href="<?php echo e(route('pvp')); ?>"      class="text-muted text-decoration-none small">Confidentialité</a></li>
                    <li><a href="<?php echo e(route('securite')); ?>" class="text-muted text-decoration-none small">Sécurité</a></li>
                    <?php if(auth()->guard()->check()): ?>
                        <li class="mt-2">
                            <a href="#" class="text-danger text-decoration-none small fw-bold"
                               data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-6 col-lg-3 text-lg-end">
                <div class="mb-3">
                    <img src="<?php echo e(asset('assets/images/1.png')); ?>" alt="Logo OkazDuCoin"
                         style="width: 130px; height: auto;">
                </div>
                <div class="d-flex justify-content-lg-end gap-3 mt-2">
                    <a href="#" class="text-muted fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>

        </div>

        <hr class="my-4 text-muted opacity-25">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted small mb-0">© <?php echo e(date('Y')); ?> L'OkazDuCoin — Tous droits réservés</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <ul class="list-inline mb-0 small">
                    <li class="list-inline-item"><a href="<?php echo e(route('pvp')); ?>"     class="text-muted text-decoration-none">Vie privée</a></li>
                    <li class="list-inline-item text-muted mx-1">·</li>
                    <li class="list-inline-item"><a href="<?php echo e(route('cgv')); ?>"     class="text-muted text-decoration-none">Mentions légales</a></li>
                    <li class="list-inline-item text-muted mx-1">·</li>
                    <li class="list-inline-item"><a href="<?php echo e(route('cookies')); ?>" class="text-muted text-decoration-none">Cookies</a></li>
                </ul>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center pb-4">
                    <i class="bi bi-box-arrow-right text-danger display-4 mb-3"></i>
                    <h5 class="fw-bold">Déconnexion</h5>
                    <p class="text-muted small">Êtes-vous sûr de vouloir quitter votre session ?</p>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4"
                            id="confirmLogoutBtn">Se déconnecter</button>
                </div>
            </div>
        </div>
    </div>

    
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
        <?php echo csrf_field(); ?>
    </form>

</footer>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> 

<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }

    gtag('consent', 'default', {
        'ad_storage':       'denied',
        'analytics_storage':'denied'
    });

    function checkConsent() {
        const hasConsent = document.cookie.split(';')
            .some(item => item.trim().startsWith('cookie_consent=true'));
        if (hasConsent) {
            gtag('consent', 'update', { 'analytics_storage': 'granted' });
            gtag('js', new Date());
            gtag('config', 'G-XXXXXXXXXX', { 'anonymize_ip': true });
        }
    }
    window.addEventListener('load', checkConsent);
</script>


<?php use Whitecube\LaravelCookieConsent\Facades\Cookies; ?>

<?php if(Cookies::hasConsentFor('analytics')): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-XXXXX-Y"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'UA-XXXXX-Y');
    </script>
<?php endif; ?>

<?php if(Cookies::hasConsentFor('marketing')): ?>
    <script>
        !function(f,b,e,v,n,t,s){
            if(f.fbq)return;
            n=f.fbq=function(){ n.callMethod ? n.callMethod.apply(n,arguments) : n.queue.push(arguments); };
            if(!f._fbq) f._fbq=n;
            n.push=n; n.loaded=!0; n.version='2.0'; n.queue=[];
            t=b.createElement(e); t.async=!0; t.src=v;
            s=b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t,s);
        }(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', 'YOUR_PIXEL_ID');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
             src="https://www.facebook.com/tr?id=YOUR_PIXEL_ID&ev=PageView&noscript=1">
    </noscript>
<?php endif; ?>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // --- Logout confirmation ---
    const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
    confirmLogoutBtn?.addEventListener('click', () => {
        document.getElementById('logout-form').submit();
    });

    // --- Alertes : ajout bouton close + fermeture auto après 8s ---
    document.querySelectorAll('.alert').forEach(alert => {
        if (!alert.querySelector('.btn-close')) {
            alert.classList.add('position-relative', 'pe-5');
            alert.insertAdjacentHTML('beforeend', `
                <button type="button"
                        class="btn-close position-absolute top-50 end-0 translate-middle-y me-3"
                        data-bs-dismiss="alert" aria-label="Fermer"></button>
            `);
        }
        setTimeout(() => {
            if (!alert.parentNode) return;
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity    = '0';
            setTimeout(() => bootstrap.Alert.getOrCreateInstance(alert).close(), 500);
        }, 7500);
    });

    // --- Owl Carousel ---
    if (typeof $.fn.owlCarousel !== 'undefined') {
        $(".owl-menu-item").owlCarousel({
            loop:              true,
            autoplay:          true,
            autoplayTimeout:   3000,
            autoplayHoverPause:true,
            nav:               false,
            dots:              true,
            responsive: {
                0:    { items: 2 },
                268:  { items: 3 },
                1000: { items: 4 }
            }
        });
    }

    // --- Filtrage isotope (si utilisé) ---
    $("p[data-rel]").on('click', function () {
        const selectedClass = $(this).attr('data-rel');
        $('#portfolio').fadeTo(50, 0.1);
        $('#portfolio div').not('.' + selectedClass).fadeOut();
        setTimeout(() => {
            $('.' + selectedClass).fadeIn();
            $('#portfolio').fadeTo(50, 1);
        }, 500);
    });

});
// === SWIPER ONGLETS CATÉGORIES ===
const swiperTabs = new Swiper('.swiperCategoryTabs', {
    slidesPerView: 'auto',
    spaceBetween: 8,
    freeMode: true,
    grabCursor: true,
});

// === SWIPER ANNONCES PAR CATÉGORIE ===
document.querySelectorAll('[class*="swiperAnnonces-"]').forEach(el => {
    new Swiper(el, {
        slidesPerView: 2.3,
        spaceBetween: 12,
        freeMode: true,
        grabCursor: true,
        pagination: {
            el: el.querySelector('.swiper-pagination'),
            clickable: true,
        },
        breakpoints: {
            768:  { slidesPerView: 3.5 },
            1024: { slidesPerView: 5.2 },
        }
    });
});

// === NAVIGATION ONGLETS → SCROLL VERS SECTION ===
document.querySelectorAll('.category-tab-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        // Retirer active sur tous
        document.querySelectorAll('.category-tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // Scroll vers la section correspondante
        const target = document.getElementById(this.dataset.target);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// === ACTIVER L'ONGLET AU SCROLL (IntersectionObserver) ===
const sections = document.querySelectorAll('.category-section');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const id = entry.target.id;
            document.querySelectorAll('.category-tab-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.target === id);
            });
        }
    });
}, { threshold: 0.3 });

sections.forEach(s => observer.observe(s));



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
</body>
</html><?php /**PATH C:\xampp\projet-l11\resources\views/welcome.blade.php ENDPATH**/ ?>