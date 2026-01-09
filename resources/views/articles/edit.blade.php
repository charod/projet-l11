@extends('layouts.app2')

@section('content')
<div class="container">
    <h1 class="my-4">Modifier l'article</h1>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nom de l'article :</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $article->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description :</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $article->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Prix :</label>
            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $article->price) }}" required min="0">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="city_id" class="form-label">Ville :</label>
            <select name="city_id" id="city_id" class="form-select @error('city_id') is-invalid @enderror" required>
                <option value="">-- Sélectionner une ville --</option>
                @foreach($cities as $city)
                    <option value="{{ $city->id }}" {{ (old('city_id', $article->city_id) == $city->id) ? 'selected' : '' }}>
                        {{ $city->name }}
                    </option>
                @endforeach
            </select>
            @error('city_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Catégorie :</label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="">-- Sélectionner une catégorie --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (old('category_id', $article->category_id) == $category->id) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" class="form-control @error('telephone') is-invalid @enderror" id="telephone" name="telephone" value="{{ old('telephone', $article->telephone ?? '') }}">
            @error('telephone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $article->email ?? '') }}" {{ Auth::user()->id === $article->user_id ? 'readonly' : '' }}>
            {{-- L'email de l'article est souvent celui de l'utilisateur, donc le rendre readonly pour l'auteur est logique --}}
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="type_remise" class="form-label">Type de remise</label>
            <select name="type_remise" id="type_remise" class="form-control @error('type_remise') is-invalid @enderror" required>
                <option value="">-- Sélectionner le type de remise --</option>
                @foreach($remiseOptions as $key => $label)
                    <option
                        value="{{ $key }}"
                        {{ (old('type_remise', $article->type_remise ?? null) == $key) ? 'selected' : '' }}
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('type_remise')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="state" class="form-label">État de l'article</label>
            <select name="state" id="state" class="form-control @error('state') is-invalid @enderror" required>
                <option value="">-- Sélectionner l'état --</option>
                @foreach($stateOptions as $key => $label)
                    <option
                        value="{{ $key }}"
                        {{ (old('state', $article->state ?? null) == $key) ? 'selected' : '' }}
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('state')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="package_size_profile" class="form-label">Taille estimée du colis</label>
            <select name="package_size_profile" id="package_size_profile" class="form-control @error('package_size_profile') is-invalid @enderror" required>
                <option value="">-- Sélectionner une taille --</option>
                @foreach (config('shipping.package_profiles') as $key => $profile)
                    <option value="{{ $key }}" {{ (old('package_size_profile', $article->package_size_profile ?? null) == $key) ? 'selected' : '' }}>
                        {{ $profile['label'] }}
                    </option>
                @endforeach
            </select>
            <div class="form-text text-muted">
                Choisissez la taille de colis qui correspond le mieux à votre article.
            </div>
            @error('package_size_profile')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Photos actuelles :</label>
            <div class="d-flex flex-wrap">
                @foreach($article->photos as $photo)
                    <div class="photo-container position-relative me-2 mb-2">
                       {{-- Utilisation de asset() ou Storage::url() pour les images stockées --}}
                       <img src="{{ Storage::url($photo->url) }}" alt="Photo de {{ $article->name }}" class="img-thumbnail" width="100">

                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 mt-1 me-1 remove-photo" data-photo-id="{{ $photo->id }}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label for="photos" class="form-label">Ajouter de nouvelles photos (max 3) :</label>
            <input type="file" name="photos[]" id="photos" class="form-control @error('photos') is-invalid @enderror" multiple>
            <small class="text-muted">Sélectionnez jusqu'à 3 nouvelles photos. Les anciennes photos non remplacées seront conservées.</small>
            @error('photos')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @error('photos.*') {{-- Erreurs pour chaque fichier --}}
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div id="photo-preview" class="row mt-3"></div>

        <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
</div>

<script>
    document.querySelectorAll('.remove-photo').forEach(button => {
        button.addEventListener('click', function() {
            const photoId = this.dataset.photoId; // Récupérer l'ID de la photo

            if (confirm('Voulez-vous vraiment supprimer cette photo ?')) {
                fetch(`/photos/${photoId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Réponse du serveur :", data);
                    if (data.success) {
                        this.closest('.photo-container').remove();
                    } else {
                        alert(data.message || 'Une erreur est survenue lors de la suppression.');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion avec le serveur.');
                });
            }
        });
    });

    // Script pour l'aperçu des nouvelles photos (si non déjà inclus ailleurs)
    document.getElementById('photos').addEventListener('change', function(event) {
        const previewContainer = document.getElementById('photo-preview');
        previewContainer.innerHTML = ''; // Effacer les aperçus précédents

        Array.from(event.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgCol = document.createElement('div');
                imgCol.className = 'col-md-3 mb-3';
                imgCol.innerHTML = `
                    <img src="${e.target.result}" class="img-thumbnail" alt="Aperçu photo">
                `;
                previewContainer.appendChild(imgCol);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection