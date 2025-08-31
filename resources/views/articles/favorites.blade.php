@extends('layouts.app2')

@section('content')
<style>
    /* Styles existants */
    .btn-favorite {
        transition: all 0.3s ease;
        /* Ajout d'un z-index élevé pour s'assurer qu'il est cliquable avant la carte */
        z-index: 20; 
        position: relative; /* Nécessaire pour que z-index fonctionne */
    }
    .btn-favorite:hover {
        transform: scale(1.1);
    }
    .bi-heart-fill {
        color: #dc3545;
    }
    /* Ancienne hauteur pour card-img-top, nous allons la redéfinir */
    /* .card-img-top {
        height: 200px;
        object-fit: cover;
    } */

    /* Nouveaux styles pour l'affichage en colonne avec disposition horizontale */
    .card {
        border-radius: 0.5rem;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
        cursor: pointer; /* Indique que la carte est cliquable */
    }

    .card-link-area { /* Nouvelle classe pour la zone cliquable principale */
        display: block;
        height: 100%;
        text-decoration: none; /* Supprime le soulignement par défaut des liens */
        color: inherit; /* Hérite de la couleur du texte parent */
    }
    .card-link-area:hover {
        text-decoration: none;
        color: inherit;
    }

    .card .row.g-0 .col-md-4 img {
        border-top-left-radius: 0.5rem; /* Coins arrondis en haut et en bas à gauche */
        border-bottom-left-radius: 0.5rem;
        border-top-right-radius: 0; /* Pas de coins arrondis à droite */
        border-bottom-right-radius: 0;
        height: 100%;
        object-fit: cover;
        min-height: 180px; /* Assure une hauteur minimale pour la zone d'image */
    }

    .card .row.g-0 .col-md-4 .bg-light { /* Pour le placeholder "Aucune photo" */
        border-top-left-radius: 0.5rem;
        border-bottom-left-radius: 0.5rem;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        height: 100%;
        min-height: 180px;
    }

    /* Ajustement pour le bouton favori au-dessus de l'image */
    .card .image-wrapper { /* Conteneur pour l'image et le bouton favori */
        position: relative;
        height: 100%;
    }
    .card .favorite-button-container { /* Conteneur spécifique pour le bouton favori */
        position: absolute;
        top: 0;
        right: 0;
        padding: 0.5rem;
        z-index: 10; /* Assure que le bouton est au-dessus de l'image */
    }
</style>

<div class="container py-4"> {{-- Ajout de padding vertical pour l'esthétique --}}
    <h1>Mes articles favoris</h1>

    @if($articles->isEmpty())
        <div class="alert alert-info text-center py-3" role="alert">
            <i class="fas fa-info-circle me-2"></i> Vous n'avez aucun article favori pour le moment.
        </div>
    @else
        {{-- Changement de la grille pour afficher les articles en une seule colonne sur tous les écrans --}}
        <div class="row row-cols-1 g-4"> {{-- Utilisation de row-cols-1 pour une seule colonne --}}
            @foreach($articles as $article)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="row g-0"> {{-- Utilise une grille interne pour l'image et le contenu côte à côte --}}
                        <div class="col-md-4"> {{-- Colonne pour l'image (prend 4/12 de la largeur sur les écrans moyens et plus) --}}
                            <div class="image-wrapper">
                                @if($article->photos->isNotEmpty())
                                    <a href="{{ route('articles.show', $article->id) }}" class="card-link-area"> {{-- Lien sur l'image --}}
                                        <img src="{{ $article->photos->first()->url }}" class="img-fluid rounded-start" alt="Image de {{ $article->name }}" style="height: 250%; object-fit: cover; min-height: 40px;">
                                    </a>
                                @else
                                    <a href="{{ route('articles.show', $article->id) }}" class="card-link-area bg-light d-flex align-items-center justify-content-center rounded-start"> {{-- Lien sur le placeholder --}}
                                        <span class="text-muted">Aucune photo</span>
                                    </a>
                                @endif

                                <div class="favorite-button-container">
                                    <form action="{{ route('articles.favorite', $article) }}" method="POST">
                                        @csrf
                                        @method('DELETE') {{-- Pour retirer des favoris --}}
                                        <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 btn-favorite">
                                            <i class="bi bi-heart-fill fs-5"></i>
                                        </button>
                                    </form>
                                </div>

                                @if($article->photos->count() > 1)
                                    <span class="position-absolute bottom-0 end-0 bg-white px-2 py-1 m-1 rounded-circle border" style="z-index: 1;">
                                        {{ $article->photos->count() }} <i class="bi bi-images"></i>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-8"> {{-- Colonne pour le contenu (prend 8/12 de la largeur) --}}
                            <a href="{{ route('articles.show', $article->id) }}" class="card-link-area"> {{-- Lien sur la zone de contenu --}}
                                <div class="card-body d-flex flex-column h-100">
                                    <h5 class="card-title text-truncate mb-2">{{ $article->name }}</h5>
                                    <p class="card-text text-muted flex-grow-1 mb-3">{{ Str::limit($article->description, 100) }}</p>

                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                        <strong class="text-primary fs-5">{{ number_format($article->price, 2) }} €</strong>
                                        <small class="text-muted text-end">
                                            @if($article->city)
                                                <i class="bi bi-geo-alt"></i> {{ $article->city->name }}
                                                @if(isset($article->distance))
                                                    ({{ number_format($article->distance, 1) }} km)
                                                @endif
                                            @else
                                                <i class="bi bi-geo-alt"></i> Ville inconnue
                                            @endif
                                        </small>
                                    </div>
                                </div> {{-- Fin card-body --}}
                            </a>
                        </div> {{-- Fin col-md-8 --}}
                    </div> {{-- Fin row g-0 --}}
                </div> {{-- Fin card --}}
            </div> {{-- Fin col --}}
            @endforeach
        </div>

        <div class="mt-4">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
{{-- Aucun script JS n'est plus nécessaire pour la redirection de carte car c'est géré par les balises <a> --}}
@endsection