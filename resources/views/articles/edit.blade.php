@extends('layouts.app2')

@section('content')
<div class="container">
    <h1 class="my-4">Modifier l'article</h1>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Champ pour le nom -->
        <div class="mb-3">
            <label for="name" class="form-label">Nom de l'article :</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $article->name) }}" required>
        </div>

        <!-- Champ pour la description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description :</label>
            <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $article->description) }}</textarea>
        </div>

        <!-- Champ pour le prix -->
        <div class="mb-3">
            <label for="price" class="form-label">Prix :</label>
            <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $article->price) }}" required>
        </div>

        <!-- Sélection de la ville -->
        <div class="mb-3">
            <label for="city_id" class="form-label">Ville :</label>
            <select name="city_id" id="city_id" class="form-select" required>
                @foreach($cities as $city)
                    <option value="{{ $city->id }}" {{ $article->city_id == $city->id ? 'selected' : '' }}>
                        {{ $city->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Sélection de la catégorie -->
        <div class="mb-3">
            <label for="category_id" class="form-label">Catégorie :</label>
            <select name="category_id" id="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $article->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
<div class="mb-3">
    <label for="telephone" class="form-label">Téléphone</label>
    <input type="text" class="form-control" id="telephone" name="telephone" value="{{ old('telephone', $article->telephone ?? '') }}">
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $article->email ?? '') }}">
</div>
        <!-- Affichage des photos actuelles avec la croix pour suppression -->
        <div class="mb-3">
            <label class="form-label">Photos actuelles :</label>
            <div class="d-flex flex-wrap">
                @foreach($article->photos as $photo)
                    <div class="photo-container position-relative me-2 mb-2">
                       <img src="{{ $photo->url }}" alt="Photo de {{ $article->name }}" class="img-thumbnail" width="100">

                        
                        <!-- Croix pour supprimer la photo -->
                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 mt-1 me-1 remove-photo" data-photo-id="{{ $photo->id }}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Champ pour ajouter de nouvelles photos -->
        <div class="mb-3">
            <label for="photos" class="form-label">Ajouter de nouvelles photos (max 3) :</label>
            <input type="file" name="photos[]" id="photos" class="form-control" multiple>
            <small class="text-muted">Sélectionnez jusqu'à 3 nouvelles photos</small>
        </div>

        <!-- Aperçu des nouvelles photos -->
        <div id="photo-preview" class="row mt-3"></div>

        <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
</div>

<!-- Script pour gérer la suppression des photos -->
<script>
    document.querySelectorAll('.remove-photo').forEach(button => {
        button.addEventListener('click', function() {
            const photoId = this.dataset.photoId;  // Récupérer l'ID de la photo

            // Demander une confirmation à l'utilisateur avant de supprimer la photo
            if (confirm('Voulez-vous vraiment supprimer cette photo ?')) {
                // Envoi de la requête DELETE pour supprimer la photo
                fetch(`/photos/${photoId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())  // Réponse du serveur
                .then(data => {
                    console.log("Réponse du serveur :", data);
                    
                    // Si la suppression est réussie
                    if (data.success) {
                        // Retirer la photo de l'affichage
                        this.closest('.photo-container').remove();
                    } else {
                        // Si une erreur se produit, afficher un message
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
</script>
@endsection
