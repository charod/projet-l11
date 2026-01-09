

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <!-- Titre principal -->
    <div class="text-center mb-5">
        <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-lg" 
             style="width: 130px; height: 130px;">
            <i class="bi bi-gift-fill fs-1"></i>
        </div>
        <h1 class="display-4 fw-bold text-danger mb-3">Dons gratuits</h1>
        <p class="lead text-muted fs-5">
            Trouvez des objets offerts gratuitement près de chez vous
        </p>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Formulaire de recherche + filtres -->
    <form action="<?php echo e(route('donations.index')); ?>" method="GET" class="mb-5 p-4 bg-white rounded-4 shadow-lg border">
        <div class="row g-3 align-items-end">

            <!-- Recherche par mot-clé -->
            <div class="col-lg-5">
                <label class="form-label fw-bold text-primary">
                    <i class="bi bi-search me-2"></i>Que cherchez-vous ?
                </label>
                <div class="input-group input-group-lg">
                    <input type="text" 
                           name="query" 
                           class="form-control rounded-pill shadow-sm" 
                           placeholder="ex: canapé, jouet, vélo..." 
                           value="<?php echo e(request('query')); ?>">
                    <button type="submit" class="btn btn-danger rounded-pill px-5">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <!-- Catégorie -->
            <div class="col-lg-4">
                <label class="form-label fw-bold text-primary">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>Catégorie
                </label>
                <select name="category_id" class="form-select form-select-lg rounded-pill shadow-sm">
                    <option value="">Toutes les catégories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" 
                                <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Proximité -->
            <div class="col-lg-3">
                <label class="form-label fw-bold text-primary">
                    <i class="bi bi-geo-alt-fill me-2"></i>Localisation
                </label>
                <button type="button" class="btn btn-outline-danger btn-lg w-100 rounded-pill shadow-sm" 
                        data-bs-toggle="modal" data-bs-target="#nearbyModal">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    Près de moi
                </button>
            </div>
        </div>

        <!-- Bouton effacer filtres -->
        <?php if(request()->hasAny(['query', 'category_id', 'lat', 'radius'])): ?>
            <div class="text-center mt-3">
                <a href="<?php echo e(route('donations.index')); ?>" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-x-circle me-2"></i>Effacer les filtres
                </a>
            </div>
        <?php endif; ?>
    </form>

    <!-- Résultats -->
    <?php if($donations->isEmpty()): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted mb-4"></i>
            <h3 class="text-muted">Aucun don trouvé</h3>
            <p class="text-muted">
                Essayez avec d'autres mots-clés ou élargissez votre recherche.
            </p>
            <a href="<?php echo e(route('donations.index')); ?>" class="btn btn-outline-primary mt-3">
                Voir tous les dons
            </a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
            <?php $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow rounded-4 overflow-hidden position-relative hover-lift">
                        
                        <!-- Badge DON -->
                        <div class="position-absolute top-0 start-0 m-3 z-3">
                            <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill shadow animate__animated animate__pulse animate__infinite">
                                <i class="bi bi-gift-fill me-1"></i> DON
                            </span>
                        </div>

                        <!-- Photo -->
                        <a href="<?php echo e(route('donations.show', $donation)); ?>" class="text-decoration-none">
                            <?php if($donation->photos->isNotEmpty()): ?>
                                <img src="<?php echo e($donation->photos->first()->url); ?>" 
                                     class="card-img-top" 
                                     style="height: 220px; object-fit: cover;"
                                     alt="<?php echo e($donation->name); ?>">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                    <i class="bi bi-gift fs-1 text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </a>

                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title fw-bold text-dark mb-2">
                                <?php echo e(Str::limit($donation->name, 40)); ?>

                            </h5>
                            <p class="text-muted small mb-3 flex-grow-1">
                                <?php echo e(Str::limit($donation->description, 80)); ?>

                            </p>

                            <div class="d-flex justify-content-between align-items-end">
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    <?php echo e($donation->city->name ?? 'Non précisé'); ?>

                                </small>
                                <small class="text-muted">
                                    <?php echo e($donation->created_at->diffForHumans()); ?>

                                </small>
                            </div>
                        </div>

                        <!-- Favori -->
                        <?php if(auth()->guard()->check()): ?>
                            <div class="position-absolute top-0 end-0 m-3">
                                <form action="<?php echo e(route('donations.favorite', $donation)); ?>" method="POST" class="favorite-form">
                                    <?php echo csrf_field(); ?>
                                    <?php if(auth()->user()->favoriteDonations->contains($donation)): ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-light rounded-circle shadow">
                                            <i class="bi bi-heart-fill text-danger"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-sm btn-light rounded-circle shadow">
                                            <i class="bi bi-heart text-muted"></i>
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            <?php echo e($donations->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>


<?php echo $__env->make('partials.nearby_modal', ['route' => 'donations.index'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<style>
.hover-lift {
    transition: all 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(220,53,69,0.25) !important;
}
</style>


<script>
document.querySelectorAll('.favorite-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const isDelete = !!form.querySelector('input[name="_method"]');
        
        fetch(form.action, {
            method: isDelete ? 'DELETE' : 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            const icon = form.querySelector('i');
            if (data.is_favorite) {
                icon.classList.replace('bi-heart', 'bi-heart-fill');
                icon.classList.replace('text-muted', 'text-danger');
            } else {
                icon.classList.replace('bi-heart-fill', 'bi-heart');
                icon.classList.replace('text-danger', 'text-muted');
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/donations/index.blade.php ENDPATH**/ ?>