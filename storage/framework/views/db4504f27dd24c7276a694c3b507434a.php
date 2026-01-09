
<div class="modal fade" id="nearbyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">
            <form action="<?php echo e(route($route ?? 'donations.index')); ?>" method="GET">
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-geo-alt-fill me-2"></i>
                        Recherche autour de moi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">

                    <!-- Catégorie -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Catégorie</label>
                        <select name="category_id" class="form-select form-select-lg">
                            <option value="">Toutes les catégories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Rayon -->
                    <div class="mb-4">
                        <label class="form-label fw-bold d-flex justify-content-between">
                            <span>Rayon de recherche</span>
                            <span class="text-primary"><strong id="radiusValue">10</strong> km</span>
                        </label>
                        <input type="range" class="form-range" name="radius" id="radiusSlider" 
                               min="1" max="100" value="<?php echo e(request('radius', 10)); ?>" step="5">
                        <div class="d-flex justify-content-between text-muted small">
                            <span>1 km</span>
                            <span>100 km</span>
                        </div>
                    </div>

                    <!-- Géolocalisation -->
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="useLocation" checked>
                        <label class="form-check-label fw-bold" for="useLocation">
                            Utiliser ma position actuelle
                        </label>
                    </div>

                    <input type="hidden" name="lat" id="lat">
                    <input type="hidden" name="lng" id="lng">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-5">
                        <i class="bi bi-search me-2"></i>
                        Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('radiusSlider')?.addEventListener('input', function() {
    document.getElementById('radiusValue').textContent = this.value;
});

// Géolocalisation automatique
document.getElementById('useLocation')?.addEventListener('change', function() {
    if (this.checked && navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            document.getElementById('lat').value = pos.coords.latitude;
            document.getElementById('lng').value = pos.coords.longitude;
        });
    }
});
</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/nearby_modal.blade.php ENDPATH**/ ?>