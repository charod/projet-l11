<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    ...
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="current-user-id" content="<?php echo e(auth()->id()); ?>">
    <meta name="current-user-name" content="<?php echo e(auth()->user()->name); ?>">


 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom fonts for this template -->
    <link href="<?php echo e(asset('vendor/fontawesome-free/css/all.min.css')); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Custom styles for this template -->
    <link href="<?php echo e(asset('css/sb-admin-2.min.css')); ?>" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<!-- Ajouter Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
<!-- Ajouter Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="#">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>

            <!-- Nav Item - Utilisateurs -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers"
                    aria-expanded="true" aria-controls="collapseUsers">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
                <div id="collapseUsers" class="collapse" aria-labelledby="headingUsers" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion des utilisateurs :</h6>
                        <a class="collapse-item" href="<?php echo e(route('admin.users.index')); ?>">Liste des utilisateurs</a>
                        <a class="collapse-item" href="<?php echo e(route('register')); ?>">Ajouter un utilisateur</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Catégories -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCategories"
                    aria-expanded="true" aria-controls="collapseCategories">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Troc</span>
                </a>
                <div id="collapseCategories" class="collapse" aria-labelledby="headingCategories" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion des Trocs :</h6>
                        <a class="collapse-item" href="<?php echo e(route('echanges.index')); ?>">Articles en Troc</a>
                        <a class="collapse-item" href="<?php echo e(route('echanges.create')); ?>">Trocquer un article</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Articles -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseArticles"
                    aria-expanded="true" aria-controls="collapseArticles">
                    <i class="fas fa-fw fa-newspaper"></i>
                    <span>Articles</span>
                </a>
                <div id="collapseArticles" class="collapse" aria-labelledby="headingArticles" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion des articles en vente:</h6>
                        <a class="collapse-item" href="<?php echo e(route('articles.create')); ?>">Vendre un article</a>
                        <a class="collapse-item" href="<?php echo e(route('articles.index')); ?>">Articles en Vente</a>
                    </div>
                </div>
            </li>
    <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseArticles"
                    aria-expanded="true" aria-controls="collapseArticles">
                    <i class="fas fa-fw fa-newspaper"></i>
                    <span>Admin</span>
                </a>
                <div id="collapseArticles" class="collapse" aria-labelledby="headingArticles" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion Administrateur</h6>
                        <a class="collapse-item" href="<?php echo e(route('admin.reports.index')); ?>">Signalements</a>
                      
                    </div>
                </div>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                      
                            <!-- Dropdown - Alerts -->
                           <!-- Nav Item - Alerts -->
<li class="nav-item dropdown no-arrow mx-1">
    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-bell fa-fw"></i>
        <?php if(isset($navbarNotifications) && $navbarNotifications->count() > 0): ?>
            <span class="badge badge-danger badge-counter"><?php echo e($navbarNotifications->count()); ?></span>
        <?php endif; ?>
    </a>
    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
        <h6 class="dropdown-header">Centre d'alertes</h6>
        <?php $__empty_1 = true; $__currentLoopData = $navbarNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $route = '#'; // Lien par défaut
                $icon = 'fas fa-info-circle text-white'; // Icône par défaut
                $message = 'Nouvelle notification';
                
                // Vérifier le type de la notification et adapter le lien et le contenu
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
                
                // Vous pouvez ajouter d'autres types de notifications ici
            ?>
            <a class="dropdown-item d-flex align-items-center" href="<?php echo e($route); ?>">
                <div class="mr-3">
                    <div class="icon-circle bg-primary">
                        <i class="<?php echo e($icon); ?>"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-500"><?php echo e(\Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y')); ?></div>
                    <span class="font-weight-bold"><?php echo e($message); ?></span>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <a class="dropdown-item text-center small text-gray-500">Aucune notification</a>
        <?php endif; ?>
        <a class="dropdown-item text-center small text-gray-500" href="<?php echo e(route('notifications.index')); ?>">Voir toutes les alertes</a>
    </div>
</li>


                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Douglas McGee</span>
                                <img class="img-profile rounded-circle" src="<?php echo e(asset('img/undraw_profile.svg')); ?>">
                            </a>
                            <!-- Dropdown - User Information -->
                           <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
    aria-labelledby="userDropdown">
    <?php if(Auth::check()): ?>
    <a class="dropdown-item" href="<?php echo e(route('users.show', Auth::user()->id)); ?>">
        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
        Profil
    </a>
    <a class="dropdown-item" href="<?php echo e(route('wallet.index')); ?>">
        <i class="bi bi-cash-coin me-2 text-gray-400"></i>
        Portemonnaie
    </a>
<?php endif; ?>

  <a href="<?php echo e(route('messages.index')); ?>" class="nav-link">
            <i class="bi bi-chat-dots-fill icon"></i>
            <span>Messages</span>
        </a>


<div class="dropdown-divider"></div>
<a class="dropdown-item" href="<?php echo e(route('user.purchases')); ?>">
    <i class="bi bi-bag-check-fill me-2 text-gray-400"></i>
    Mes Achats
</a>
<a class="dropdown-item" href="<?php echo e(route('user.sold.items')); ?>">
    <i class="bi bi-tags-fill me-2 text-gray-400"></i>
    Mes Ventes en Cours
</a>


<div class="dropdown-divider"></div>
 <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
        Déconnexion
    </a>
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
    </form>

                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?php echo $__env->yieldContent('page-title', 'Tableau de bord'); ?></h1>
                    </div>

                    <!-- Main Content -->
                    <main>
                        <?php echo $__env->yieldContent('content'); ?>
                    </main>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

<?php echo $__env->yieldPushContent('scripts'); ?>

</body>
            <!-- Footer -->
 

            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Prêt à partir ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Sélectionnez "Déconnexion" ci-dessous si vous êtes prêt à mettre fin à votre session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-primary" href="<?php echo e(route('logout')); ?>">Déconnexion</a>
                </div>
            </div>
        </div>
       
    </div>

    <!-- Bootstrap core JavaScript -->
    <script src="<?php echo e(asset('vendor/jquery/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>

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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Bootstrap JS (et Popper.js pour le bon fonctionnement des composants comme le carrousel) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <!-- Core plugin JavaScript -->
    <script src="<?php echo e(asset('vendor/jquery-easing/jquery.easing.min.js')); ?>"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom scripts for all pages -->
    <script src="<?php echo e(asset('js/sb-admin-2.min.js')); ?>"></script>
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
    <!-- Page level plugins -->
    <script src="<?php echo e(asset('vendor/chart.js/Chart.min.js')); ?>"></script>

    <!-- Page level custom scripts -->
    <script src="<?php echo e(asset('js/demo/chart-area-demo.js')); ?>"></script>
    <script src="<?php echo e(asset('js/demo/chart-pie-demo.js')); ?>"></script>
<script src="<?php echo e(asset('js/app.js')); ?>" defer></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link
  rel="stylesheet"
  href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
  integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
  crossorigin=""
/>
<script
  src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
  integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM="
  crossorigin=""
>   </script><?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
    <!-- Leaflet JS -->


</html><?php /**PATH C:\xampp\projet-l11\resources\views/layouts/app.blade.php ENDPATH**/ ?>