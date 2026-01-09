@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Header magnifique -->
            <div class="text-center mb-5">
                <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                     style="width: 100px; height: 100px;">
                    <i class="bi bi-gift-fill fs-1"></i>
                </div>
                <h1 class="display-5 fw-bold text-danger">Faire un don gratuit</h1>
                <p class="lead text-muted">
                    Offrez une seconde vie à vos objets • 100% gratuit • Remise en main propre
                </p>
            </div>

            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-5">

                    <form action="{{ route('donations.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Titre du don -->
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5 text-primary">
                                <i class="bi bi-tag-fill me-2"></i>Titre du don
                            </label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                   placeholder="ex: Canapé 3 places en bon état" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5 text-primary">
                                <i class="bi bi-file-text me-2"></i>Description détaillée
                            </label>
                            <textarea name="description" class="form-control" rows="6" 
                                      placeholder="Décrivez l'état, les dimensions, pourquoi vous le donnez..." required></textarea>
                        </div>

                        <!-- Localisation -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Code postal</label>
                                <input type="text" id="postal_code" class="form-control form-control-lg" 
                                       placeholder="75001" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ville</label>
                                <input type="hidden" name="city_id" id="city_id">
                                <input type="text" id="city_name" class="form-control form-control-lg" 
                                       placeholder="Paris" readonly required>
                                <div id="city-list" class="list-group mt-2" style="max-height: 200px; overflow-y: auto; display: none;"></div>
                            </div>
                        </div>

                        <!-- Catégorie -->
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5 text-primary">
                                <i class="bi bi-grid-3x3-gap-fill me-2"></i>Catégorie
                            </label>
                            <select name="category_id" class="form-select form-select-lg" required>
                                <option value="">Choisissez une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Contact (optionnel) -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Téléphone (facultatif)</label>
                                <input type="text" name="telephone" class="form-control" 
                                       placeholder="06 12 34 56 78">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email (automatique)</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->email }}" readonly>
                            </div>
                        </div>

                        <!-- Photos -->
                        <div class="mb-5">
                            <label class="form-label fw-bold fs-5 text-primary">
                                <i class="bi bi-camera-fill me-2"></i>Photos (jusqu'à 5)
                            </label>
                            <div class="d-flex gap-3 flex-wrap">
                                <label class="btn btn-outline-primary btn-lg">
                                    <i class="bi bi-images me-2"></i>Galerie
                                    <input type="file" name="photos[]" multiple accept="image/*" class="d-none" onchange="previewPhotos(event)">
                                </label>
                                <label class="btn btn-outline-success btn-lg">
                                    <i class="bi bi-camera me-2"></i>Caméra
                                    <input type="file" name="photos[]" accept="image/*" capture="environment" class="d-none" onchange="previewPhotos(event)">
                                </label>
                            </div>
                            <div id="photo-preview" class="row mt-4 g-3"></div>
                        </div>

                        <!-- Bouton final -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-danger btn-lg px-5 py-3 rounded-pill shadow-lg">
                                <i class="bi bi-gift-fill me-3 fs-4"></i>
                                Publier mon don gratuit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPTS --}}
<script>
// Recherche ville par code postal
document.getElementById('postal_code').addEventListener('input', function() {
    const cp = this.value.trim();
    const list = document.getElementById('city-list');
    
    if (cp.length < 3) {
        list.style.display = 'none';
        return;
    }

    fetch(`/api/cities?postal_code=${cp}`)
        .then(r => r.json())
        .then(cities => {
            list.innerHTML = '';
            if (cities.length === 0) {
                list.innerHTML = '<div class="list-group-item">Aucune ville</div>';
            } else {
                cities.forEach(city => {
                    const item = document.createElement('div');
                    item.className = 'list-group-item list-group-item-action';
                    item.textContent = `${city.name} (${city.postal_code})`;
                    item.onclick = () => {
                        document.getElementById('city_name').value = `${city.name} (${city.postal_code})`;
                        document.getElementById('city_id').value = city.id;
                        list.style.display = 'none';
                    };
                    list.appendChild(item);
                });
            }
            list.style.display = 'block';
        });
});

// Preview photos
function previewPhotos(e) {
    const preview = document.getElementById('photo-preview');
    preview.innerHTML = '';
    
    Array.from(e.target.files).slice(0, 5).forEach(file => {
        const reader = new FileReader();
        reader.onload = ev => {
            const col = document.createElement('div');
            col.className = 'col-md-4';
            col.innerHTML = `<img src="${ev.target.result}" class="img-fluid rounded shadow">`;
            preview.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
}
</script>

<style>
#city-list .list-group-item:hover {
    background-color: #e3f2fd;
    cursor: pointer;
}
</style>
@endsection