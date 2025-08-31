@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer un nouvel article</h1>
    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">Nom de l'article</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label for="price">Prix</label>
            <input type="number" step="0.01" name="price" id="price" class="form-control" required>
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
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
       </div>
        <div class="form-group">
            <label for="photos">Photos (max 3)</label>
            <input type="file" name="photos[]" id="photos" class="form-control" multiple required>
        </div>
        <div id="photo-preview" class="row mt-3"></div>
        <button type="submit" class="btn btn-primary">Créer l'article</button>
    </form>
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
</script>
@endsection
