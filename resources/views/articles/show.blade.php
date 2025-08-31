@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $article->name }}</h1>
    <p>{{ $article->description }}</p>
    <p><strong>Prix :</strong> {{ $article->price }} €</p>
    <p><strong>Catégorie :</strong> {{ $article->category->name }}</p>

    <div class="row">
        <!-- Colonne pour le carrousel des images de l'article -->
        <div class="col-md-6">
            @if($article->photos->count() > 1)
                <!-- Carrousel Bootstrap -->
                <div id="articleImagesCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($article->photos as $index => $photo)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ $photo->url }}" alt="Photo de {{ $article->name }}" class="img-thumbnail" width="100">
                            </div>
                        @endforeach
                    </div>
                    <!-- Contrôles de navigation (flèches) -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#articleImagesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Précédent</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#articleImagesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Suivant</span>
                    </button>
                </div>
            @else
                <!-- Si l'article n'a qu'une seule photo, affichez l'image normalement -->
              @if($article->photos->isNotEmpty())
    @foreach($article->photos as $index => $photo)
        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
            <!-- Utilisez asset() ou storage() selon où sont stockées vos images -->
           <img src="{{ $photo->url }}" alt="Photo de {{ $article->name }}" class="img-thumbnail" width="500" height="1000">
        </div>
    @endforeach
@endif
            @endif
        </div>

        <!-- Colonne pour la carte de la ville -->
        <div class="col-md-6">
            <div id="map" style="height: 350px; width: 100%;"></div>
        </div>
    </div>

    <!-- Ajouter un script pour la carte -->
   @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if($article->city && $article->city->latitude && $article->city->longitude)
                var map = L.map('footer-map').setView([{{ $article->city->latitude }}, {{ $article->city->longitude }}], 11);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);
                L.marker([{{ $article->city->latitude }}, {{ $article->city->longitude }}])
                    .addTo(map)
                    .bindPopup("{{ $article->city->name }}<br>{{ $article->city->postal_code }}")
                    .openPopup();
            @endif
        });
    </script>
@endpush

</div>
@endsection
