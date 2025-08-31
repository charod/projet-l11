@extends('layouts.app2')

@section('content')
<div class="container">
    <h1>Liste des articles</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Ville</th>
                <th>Catégorie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $article)
                <tr>
                    <td>
                        @if($article->photos->isNotEmpty())
                            <!-- Carrousel Bootstrap pour afficher les images -->
                            <div id="carousel-{{ $article->id }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                                <div class="carousel-inner">
                                    @foreach($article->photos as $index => $photo)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                  
                                        <img src="{{ $photo->url }}" alt="Photo de {{ $article->name }}" class="img-thumbnail" width="100">

                                        </div>
                                    @endforeach
                                </div>
                                <!-- Contrôles de navigation (flèches) -->
                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $article->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Précédent</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $article->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Suivant</span>
                                </button>
                            </div>
                        @else
                            <span>Aucune photo</span>
                        @endif
                    </td>

                    <td>{{ $article->name }}</td>
                    <td>{{ $article->description }}</td>
                    <td>{{ $article->price }} €</td>
                    <td>
                        @if($article->city)
                            {{ $article->city->name }} ({{ $article->city->postal_code }})
                        @else
                            Ville non définie
                        @endif
                    </td>
                    <td>{{ $article->category->name }}</td>
                    <td>
                        <a href="{{ route('articles.show', $article->id) }}" class="btn btn-info">Voir Détails</a>
                        <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">Modifier</a>
                        
                        <!-- Formulaire de suppression avec un ID dynamique -->
                        <form id="delete-form-{{ $article->id }}" action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $article->id }})">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
// Fonction de confirmation de suppression
function confirmDelete(articleId) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Vous ne pourrez pas annuler cette action !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Soumettre le formulaire correspondant à l'utilisateur
            document.getElementById('delete-form-' + articleId).submit();
        }
    });
}

// Initialisation des carrousels
document.addEventListener('DOMContentLoaded', function() {
    // Sélectionner tous les carrousels
    const carousels = document.querySelectorAll('.carousel');
    
    // Initialiser chaque carrousel
    carousels.forEach(carousel => {
        new bootstrap.Carousel(carousel, {
            interval: 5000, // Intervalle de 5 secondes
            ride: 'carousel'
        });
    });
});
</script>
@endpush