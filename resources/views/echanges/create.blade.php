@extends('layouts.app2')

@section('content')
<div class="py-4"> {{-- Suppression de 'container' ici pour laisser le contenu respirer --}}
    
    {{-- Titre avec marge interne pour ne pas coller au bord physique du téléphone --}}
    <div class="px-3 mb-4">
        <h1 class="fw-bold text-primary">Échanger un Article</h1>
        <p class="text-muted">Remplissez les détails ci-dessous pour publier votre échange.</p>
    </div>

    <form action="{{ route('echanges.store') }}" method="POST" enctype="multipart/form-data" class="px-3">
        @csrf
        
        <div class="form-group mb-3">
            <label for="name" class="form-label fw-bold">Nom de l'article</label>
            <input type="text" name="name" id="name" class="form-control rounded-3" required>
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label fw-bold">Description</label>
            <textarea name="description" id="description" class="form-control rounded-3" rows="3" required></textarea>
        </div>
      
        <div class="mb-3">
            <label for="postal_code" class="form-label fw-bold">Code postal :</label>
            <input type="text" id="postal_code" class="form-control rounded-3" placeholder="Entrez le code postal">
        </div>
        
        <div class="mb-3">
            <label for="city_id" class="form-label fw-bold">Ville :</label>
            <input type="hidden" name="city_id" id="city_id">
            <input type="text" id="city_name" class="form-control rounded-3 bg-light" placeholder="Sélectionnez une ville" readonly>
            <div id="city-list" class="list-group mt-2 shadow-sm" style="max-height: 150px; overflow-y: auto; z-index: 1000;"></div>
        </div>
        
        <div class="form-group mb-3">
            <label for="category_id" class="form-label fw-bold">Catégorie</label>
            <select name="category_id" id="category_id" class="form-control rounded-3" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>     
       </div>

       <div class="mb-3">
            <label for="telephone" class="form-label fw-bold">Téléphone</label>
            <input type="text" class="form-control rounded-3" id="telephone" name="telephone" value="{{ old('telephone', $article->telephone ?? '') }}">
        </div>

        @auth
        <div class="mb-3">
            <label class="form-label fw-bold">Email (automatique)</label>
            <input type="text" class="form-control rounded-3 bg-light" value="{{ auth()->user()->email }}" readonly>
            <small class="text-muted">Votre email sera associé à cet article</small>
        </div>
        @endauth

       <div class="form-group mb-2">
            <label class="form-label d-block fw-bold">Photos (max 3)</label>
            <div class="d-flex gap-2">
                <label class="btn btn-outline-primary flex-grow-1">
                    📁 Galerie
                    <input type="file" name="photos[]" accept="image/*" class="d-none" multiple onchange="previewPhotos(event)">
                </label>

                <label class="btn btn-outline-success flex-grow-1">
                    📷 Caméra
                    <input type="file" name="photos[]" accept="image/*" capture="environment" class="d-none" onchange="previewPhotos(event)">
                </label>
            </div>
        </div>

        <p class="text-sm text-muted mb-3">Vous pouvez sélectionner jusqu'à 3 photos.</p>
        
        <div id="photo-preview" class="row gx-2 mt-3"></div>

        <div class="mt-4 pb-5">
            <button type="submit"
                    class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm py-3 fw-bold">
                Créer l'article
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const postalCodeInput = document.getElementById('postal_code');
    const cityListContainer = document.getElementById('city-list');
    const cityNameInput = document.getElementById('city_name');
    const cityIdInput = document.getElementById('city_id');

    // Gestion de la recherche de ville par code postal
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
                        item.classList.add('list-group-item', 'list-group-item-action', 'cursor-pointer');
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
            })
            .catch(error => console.error('Erreur lors de la récupération des villes:', error));
    });

    // Fermer la liste des villes si on clique ailleurs sur la page
    document.addEventListener('click', function(event) {
        if (!cityListContainer.contains(event.target) && event.target !== postalCodeInput) {
            cityListContainer.innerHTML = '';
        }
    });
}); // Fin du DOMContentLoaded

// Fonction globale pour la prévisualisation des photos
function previewPhotos(event) {
    const preview = document.getElementById('photo-preview');
    preview.innerHTML = "";

    const files = event.target.files;
    
    // Limitation visuelle à 3 photos (optionnel mais recommandé)
    const filesToDisplay = Array.from(files).slice(0, 3);

    filesToDisplay.forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const col = document.createElement("div");
            // Utilisation de col-4 pour que ce soit bien aligné sur mobile (3 colonnes)
            col.className = "col-4 mb-3"; 
            col.innerHTML = `
                <div class="ratio ratio-1x1 shadow-sm">
                    <img src="${e.target.result}" class="img-fluid rounded object-fit-cover" alt="Prévisualisation">
                </div>`;
            preview.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
}
</script>

@endsection
