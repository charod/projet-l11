

<?php $__env->startSection('content'); ?>
<div class="py-0">
    <div class="row g-0 mb-4">
<div class="container py-5 mt-md-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8 text-center">
            
            
            <h1 class="fw-bold mb-3 display-5" style="color: #2D3436;">Que souhaitez-vous faire ?</h1>
            <p class="lead mb-5 text-muted">Choisissez le mode de partage qui vous convient le mieux.</p>

            <div class="row g-4 justify-content-center">
                
                
                <div class="col-md-4">
                    <a href="<?php echo e(route('articles.create')); ?>" class="card-choice sale shadow-sm">
                        <div class="icon-box">
                            <i class="bi bi-cart-plus"></i>
                        </div>
                        <h3 class="fw-bold">Vendre</h3>
                        <p class="small">Vendez vos objets au meilleur prix en toute sécurité.</p>
                        <span class="btn-action">Commencer</span>
                    </a>
                </div>

                
                <div class="col-md-4">
                    <a href="<?php echo e(route('echanges.create')); ?>" class="card-choice troc shadow-sm">
                        <div class="icon-box">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <h3 class="fw-bold">Troc</h3>
                        <p class="small">Échangez vos biens contre d'autres pépites sans argent.</p>
                        <span class="btn-action">Échanger</span>
                    </a>
                </div>

                
                <div class="col-md-4">
                    <a href="<?php echo e(route('donations.create')); ?>" class="card-choice gift shadow-sm">
                        <div class="icon-box">
                            <i class="bi bi-gift-fill"></i>
                        </div>
                        <h3 class="fw-bold">Donner</h3>
                        <p class="small">Faites une bonne action et donnez une seconde vie.</p>
                        <span class="btn-action">Donner</span>
                    </a>
                </div>

            </div>

            <div class="mt-5">
                <a href="<?php echo e(url()->previous()); ?>" class="text-decoration-none text-muted fw-bold">
                    <i class="bi bi-chevron-left"></i> Retour
                </a>
            </div>
        </div>
    </div>
</div>
    </div>
</div>


<style>
    /* Structure de la carte de choix */
    .card-choice {
        display: block;
        background: #ffffff;
        padding: 40px 20px;
        border-radius: 24px;
        text-decoration: none !important;
        color: #2D3436 !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid transparent;
        height: 100%;
    }

    .card-choice:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }

    /* Boite d'icône */
    .icon-box {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 1.8rem;
        transition: transform 0.3s ease;
    }

    .card-choice:hover .icon-box {
        transform: scale(1.1) rotate(5deg);
    }

    /* Styles spécifiques par type */
    
    /* VENTE - BLEU (#3498DB) */
    .card-choice.sale .icon-box { background: rgba(52, 152, 219, 0.1); color: #3498DB; }
    .card-choice.sale:hover { border-color: #3498DB; }
    .card-choice.sale .btn-action { background: #3498DB; color: white; }

    /* TROC - ORANGE (#E67E22) */
    .card-choice.troc .icon-box { background: rgba(230, 126, 34, 0.1); color: #E67E22; }
    .card-choice.troc:hover { border-color: #E67E22; }
    .card-choice.troc .btn-action { background: #E67E22; color: white; }

    /* DON - VERT (#2ECC71) */
    .card-choice.gift .icon-box { background: rgba(46, 204, 113, 0.1); color: #2ECC71; }
    .card-choice.gift:hover { border-color: #2ECC71; }
    .card-choice.gift .btn-action { background: #2ECC71; color: white; }

    /* Petit bouton factice en bas de carte */
    .btn-action {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: bold;
        margin-top: 15px;
        font-size: 0.9rem;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/articles/create_selection.blade.php ENDPATH**/ ?>