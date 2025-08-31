@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Section image en haut de page -->
    <div class="row mb-4">
        <div class="col-12">
            @if($echange->photos->count() > 0)
                @if($echange->photos->count() > 1)
                <div id="echangeImagesCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded shadow-lg">
                         @foreach($echange->photos as $index => $photo)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ $photo->url }}" 
                                     alt="Photo de {{ $echange->name }}" 
                                     class="d-block w-100 cursor-zoom"
                                     style="max-height: 500px; object-fit: cover;"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#imageModal"
                                     onclick="showImageInModal('{{ $photo->url }}')">
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#echangeImagesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Précédent</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#echangeImagesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Suivant</span>
                    </button>
                </div>
                @else
                <div class="text-center">
                    <img src="{{ $echange->photos->first()->url }}" 
                         alt="Photo de {{ $echange->name }}" 
                         class="img-fluid rounded shadow-lg cursor-zoom"
                         style="max-height: 500px;"
                         data-bs-toggle="modal" 
                         data-bs-target="#imageModal"
                        onclick="showImageInModal('{{ $echange->photos->first()->url }}')">
                </div>
                @endif
            @else
            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                <span class="text-muted fs-4">Aucune photo disponible</span>
            </div>
            @endif
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">{{ $echange->name }}</h1>
                
                <!-- Bouton favori -->
                @auth
                <form id="favorite-form-show" action="{{ route('echanges.favorite', $echange) }}" method="POST" class="d-inline">
                    @csrf
                    @if(auth()->user()->favoriteEchanges->contains($echange))
                        @method('DELETE')
                        <button type="submit" class="btn btn-lg btn-link text-danger p-0">
                            <i class="bi bi-heart-fill fs-2"></i>
                        </button>
                    @else
                        <button type="submit" class="btn btn-lg btn-link text-muted p-0">
                            <i class="bi bi-heart fs-2"></i>
                        </button>
                    @endif
                </form>
                @endauth
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-primary fs-6">{{ $echange->category->name }}</span>
                @if($echange->city)
                <span class="badge bg-info text-dark fs-6">
                    <i class="bi bi-geo-alt"></i> {{ $echange->city->name }} ({{ $echange->city->postal_code }})
                </span>
                @endif
            </div>

            <div class="mb-4">
                <p class="lead">{{ $echange->description }}</p>
            </div>

            <!-- Carte de localisation -->
            @if($echange->city && $echange->city->latitude && $echange->city->longitude)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Localisation</h5>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: 300px; width: 100%;"></div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Section supplémentaire si besoin -->
        </div>
    </div>

    <!-- Section coordonnées en bas de page -->
    @if($echange->telephone || $echange->email)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Contact</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-center gap-4">
                        @if($echange->telephone)
                        <div class="text-center">
                            <button class="btn btn-outline-primary btn-lg rounded-circle p-3" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#phoneCollapse"
                                    aria-expanded="false"
                                    aria-controls="phoneCollapse">
                                <i class="bi bi-telephone fs-2"></i>
                            </button>
                            <div class="collapse mt-2" id="phoneCollapse">
                                <a href="tel:{{ $echange->telephone }}" class="text-decoration-none fs-5">
                                    {{ $echange->telephone }}
                                </a>
                            </div>
                        </div>
                        @endif

                        @if($echange->email)
                        <div class="text-center">
                            <button class="btn btn-outline-primary btn-lg rounded-circle p-3" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#emailCollapse"
                                    aria-expanded="false"
                                    aria-controls="emailCollapse">
                                <i class="bi bi-envelope fs-2"></i>
                            </button>
                            <div class="collapse mt-2" id="emailCollapse">
                                <a href="mailto:{{ $echange->email }}" class="text-decoration-none fs-5">
                                    {{ $echange->email }}
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal pour afficher l'image en grand -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" alt="Image agrandie">
                </div>
                
            </div>
        </div>
   
    </div>
</div>
     <div class="mb-4 text-center">
    <a href="{{ url()->previous() }}" class="btn btn-primary">
        ← Retour
    </a>
</div>
@push('scripts')
<script>
    // Initialisation de la carte
    document.addEventListener("DOMContentLoaded", function () {
        @if($echange->city && $echange->city->latitude && $echange->city->longitude)
            var map = L.map('map').setView([{{ $echange->city->latitude }}, {{ $echange->city->longitude }}], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);
            
            var marker = L.marker([{{ $echange->city->latitude }}, {{ $echange->city->longitude }}])
                .addTo(map)
                .bindPopup("<b>{{ $echange->city->name }}</b><br>{{ $echange->city->postal_code }}");
            
            marker.openPopup();
        @endif
    });

    // Afficher l'image dans la modal
    function showImageInModal(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
    }

    // Gestion du favori en AJAX
   
document.querySelectorAll('form[id^="favorite-form-"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const url = form.action;
        const methodInput = form.querySelector('input[name="_method"]');
        const method = methodInput ? methodInput.value : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            const button = form.querySelector('button');
            const icon = form.querySelector('i');

            if (method === 'DELETE') {
                // Passage en non-favori
                icon.classList.remove('bi-heart-fill', 'text-danger');
                icon.classList.add('bi-heart', 'text-muted');
                if (methodInput) {
                    methodInput.remove();
                }
                Swal.fire('Retiré des favoris', '', 'info');
            } else {
                // Passage en favori
                icon.classList.remove('bi-heart', 'text-muted');
                icon.classList.add('bi-heart-fill', 'text-danger');
                if (!methodInput) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = '_method';
                    input.value = 'DELETE';
                    form.appendChild(input);
                }
                Swal.fire('Ajouté aux favoris', '', 'success');
            }

            // Animation
            button.classList.add('animate__animated', 'animate__pulse');
            setTimeout(() => {
                button.classList.remove('animate__animated', 'animate__pulse');
            }, 1000);
        })
        .catch(error => {
            console.error('Erreur:', error);
            Swal.fire('Erreur', 'Une erreur est survenue. Veuillez réessayer.', 'error');
        });
    });
});

</script>
@endpush

@push('styles')
<style>
    .cursor-zoom {
        cursor: zoom-in;
        transition: transform 0.3s ease;
    }
    .cursor-zoom:hover {
        transform: scale(1.01);
    }
    .animate__pulse {
        --animate-duration: 0.5s;
    }
    .carousel-control-prev, .carousel-control-next {
        background-color: rgba(0,0,0,0.2);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
    }
    #map {
        border-radius: 0 0 0.375rem 0.375rem;
    }
    .btn-outline-primary.rounded-circle {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-outline-primary.rounded-circle:hover {
        background-color: var(--bs-primary);
        color: white;
    }
</style>
@endpush
@endsection