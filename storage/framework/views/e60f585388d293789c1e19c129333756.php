

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Echanger un Article</h1>
    <form action="<?php echo e(route('echanges.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="name">Nom de l'article</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" required></textarea>
        </div>
      
        
        <div class="mb-3">
            <label for="postal_code" class="form-label">Code postal :</label>
            <input type="text" id="postal_code" class="form-control" placeholder="Entrez le code postal">
        </div>
        
        <div class="mb-3">
            <label for="city_id" class="form-label">Ville :</label>
            <input type="hidden" name="city_id" id="city_id">
            <input type="text" id="city_name" class="form-control" placeholder="Sélectionnez une ville" readonly>
            <div id="city-list" class="list-group mt-2" style="max-height: 150px; overflow-y: auto;"></div>
        </div>
        
        <div class="form-group">
            <label for="category_id">Catégorie</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>     
       </div>
       <div class="mb-3">
    <label for="telephone" class="form-label">Téléphone</label>
    <input type="text" class="form-control" id="telephone" name="telephone" value="<?php echo e(old('telephone', $article->telephone ?? '')); ?>">
</div>
<?php if(auth()->guard()->check()): ?>
<div class="mb-3">
    <label class="form-label">Email (automatique)</label>
    <input type="text" class="form-control" value="<?php echo e(auth()->user()->email); ?>" readonly>
    <small class="text-muted">Votre email sera associé à cet article</small>
</div>
<?php endif; ?>
   <div class="form-group">
    <label class="form-label d-block">Photos (max 3)</label>

    <!-- Upload depuis galerie -->
    <label class="btn btn-outline-primary me-2">
        📁 Galerie
        <input type="file" name="photos[]" accept="image/*" class="d-none" multiple onchange="previewPhotos(event)">
    </label>

    <!-- Utilisation de la caméra (caméra arrière si possible) -->
    <label class="btn btn-outline-success">
        📷 Caméra
        <input type="file" name="photos[]" accept="image/*" capture="environment" class="d-none" onchange="previewPhotos(event)">
    </label>
</div>
<p class="mt-2 text-sm text-gray-500">Vous pouvez sélectionner jusqu'à 3 photos.</p>
<div id="photo-preview" class="row mt-3"></div>
  <div>
            <button type="submit"
                    class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                Créer l'article
            </button>
        </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const postalCodeInput = document.getElementById('postal_code');
    const cityListContainer = document.getElementById('city-list');
    const cityNameInput = document.getElementById('city_name');
    const cityIdInput = document.getElementById('city_id');

    postalCodeInput.addEventListener('input', function() {
        const postalCode = this.value.trim();

        if (postalCode.length < 2) {
            cityListContainer.innerHTML = '';
            return;
        }

        fetch(`/api/cities?postal_code=${postalCode}`)
            .then(response => response.json())
            .then(cities => {
                cityListContainer.innerHTML = '';

                if (cities.length === 0) {
                    cityListContainer.innerHTML = '<div class="list-group-item">Aucune ville trouvée</div>';
                } else {
                    cities.forEach(city => {
                        const item = document.createElement('div');
                        item.classList.add('list-group-item', 'list-group-item-action');
                        item.textContent = `${city.name} (${city.postal_code})`;
                        item.dataset.cityId = city.id;

                        item.addEventListener('click', function() {
                            cityNameInput.value = this.textContent;
                            cityIdInput.value = this.dataset.cityId;
                            cityListContainer.innerHTML = '';
                        });

                        cityListContainer.appendChild(item);
                    });
                }
            });
    });

    document.addEventListener('click', function(event) {
        if (!cityListContainer.contains(event.target) && event.target !== postalCodeInput) {
            cityListContainer.innerHTML = '';
        }
    });
});

function previewPhotos(event) {
    const preview = document.getElementById('photo-preview');
    preview.innerHTML = "";

    Array.from(event.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const col = document.createElement("div");
            col.className = "col-md-4 mb-3";
            col.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded">`;
            preview.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
}


</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/echanges/create.blade.php ENDPATH**/ ?>