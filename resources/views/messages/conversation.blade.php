@extends('layouts.app2')

@section('content')

    <div class="conversation-header bg-primary text-white p-3 rounded-top">
        <div class="d-flex align-items-center">
            <a href="{{ url()->previous() }}" class="text-white me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="h5 mb-0">Mes conversations</h1>
        </div>
    </div>

    @forelse($processedConversations as $convItem)
        <div class="conversation-wrapper">
            <div class="conversation-item d-flex align-items-center p-3">
                <a href="{{ route('messages.show_conversation', $convItem->id) }}"
                   class="conversation-avatar-link position-relative me-3">
                    <img src="{{ $convItem->article->photos->first()->url ?? asset('images/default.png') }}"
                         alt="Photo {{ $convItem->article->name }}"
                         class="rounded-circle conversation-avatar"
                         style="width: 82px; height: 82px; object-fit: cover; border: 4px solid #eee;">

                    {{-- Logic for online/offline badge --}}
                    {{-- Assurez-vous que $convItem->interlocutor->is_online est une propriété ou une méthode que vous avez définie dans votre modèle User --}}
                    <span class="position-absolute bottom-0 end-0 rounded-circle border border-white online-badge 
                        @if($convItem->interlocutor->is_online) bg-success @else bg-danger @endif">
                    </span>
                </a>

                <a href="{{ route('messages.show_conversation', $convItem->id) }}"
                   class="conversation-content flex-grow-1 text-decoration-none text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 conversation-name">{{ $convItem->article->name }}</h6>
                        <small class="text-muted conversation-time">
                            {{ $convItem->latest_message->created_at->format('H:i') }}
                        </small>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-0 text-muted conversation-preview">
                            {{ $convItem->interlocutor->name }}: {{ Str::limit($convItem->latest_message->content, 30) }}
                        </p>

                        @if($convItem->unread_count > 0)
                            <span class="badge bg-danger rounded-pill unread-badge">{{ $convItem->unread_count }}</span>
                        @endif
                    </div>
                </a>
            </div>
            <div class="conversation-divider"></div>
        </div>
    @empty
        <div class="empty-state text-center p-5">
            <i class="bi bi-chat-square-text text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-3">Aucune conversation pour le moment</p>
            <a href="{{ route('articles.index') }}" class="btn btn-primary mt-2">
                <i class="bi bi-search me-2"></i>Parcourir les articles
            </a>
        </div>
    @endforelse

@endsection

@push('styles')
<style>
    .conversation-container { 
        max-width: 700px; 
        margin: 0 auto; 
        box-shadow: 0 2px 15px rgba(0,0,0,0.1); 
        border-radius: 10px; 
        overflow: hidden; 
    }
    .conversation-header { 
        position: sticky; 
        top: 0; 
        z-index: 10; 
        padding: 15px; 
    }
    .conversation-list { 
        max-height: 60vh; 
        overflow-y: auto; 
    }
    .conversation-wrapper { 
        position: relative; 
        transition: all 0.3s ease; 
    }
    .conversation-divider { 
        height: 1px; 
        background: linear-gradient(90deg, transparent 10%, #eee 50%, transparent 90%); 
        margin: 0 15px; 
    }
    .conversation-item { 
        padding: 15px; 
        transition: all 0.3s ease; 
        position: relative; 
    }
    .conversation-item:hover { 
        background-color: rgba(248, 249, 250, 0.7); 
        transform: translateX(5px); 
    }
    .conversation-avatar-link { 
        display: block; 
        transition: transform 0.3s ease; 
    }
    .conversation-avatar-link:hover { 
        transform: scale(1.1); 
    }
    .conversation-avatar { 
        width: 50px; 
        height: 50px; 
        object-fit: cover; 
        border: 3px solid #fff; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        transition: all 0.3s ease; 
    }
    .online-badge { 
        width: 12px; 
        height: 12px; 
    }
    .conversation-content { 
        transition: all 0.3s ease; 
    }
    .conversation-content:hover { 
        color: #007bff !important; 
    }
    .conversation-name { 
        font-weight: 600; 
        color: #333; 
        font-size: 0.95rem; 
        transition: color 0.2s; 
    }
    .conversation-preview { 
        font-size: 0.85rem; 
        white-space: nowrap; 
        overflow: hidden; 
        text-overflow: ellipsis; 
        max-width: 70%; 
        color: #6c757d; 
    }
    .conversation-time { 
        font-size: 0.75rem; 
    }
    .unread-badge { 
        font-size: 0.7rem; 
        padding: 0.25em 0.5em; 
        animation: pulse 1.5s infinite; 
    }
    .empty-state { 
        opacity: 0.7; 
    }
    @keyframes pulse { 
        0% { transform: scale(1); } 
        50% { transform: scale(1.1); } 
        100% { transform: scale(1); } 
    }
    .conversation-list::-webkit-scrollbar { 
        width: 8px; 
    }
    .conversation-list::-webkit-scrollbar-track { 
        background: #f1f1f1; 
        border-radius: 10px; 
    }
    .conversation-list::-webkit-scrollbar-thumb { 
        background: #c1c1c1; 
        border-radius: 10px; 
    }
    .conversation-list::-webkit-scrollbar-thumb:hover { 
        background: #a8a8a8; 
    }
    
    /* Styles pour la carte */
    #map-container {
        margin-top: 2rem;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }
    #map {
        height: 400px;
        width: 100%;
        border-radius: 0 0 0.75rem 0.75rem;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des conversations
        const conversationWrappers = document.querySelectorAll('.conversation-wrapper');
        
        conversationWrappers.forEach(wrapper => {
            wrapper.addEventListener('mouseenter', function() {
                this.querySelector('.conversation-item').style.transform = 'translateX(5px)';
                this.querySelector('.conversation-avatar').style.boxShadow = '0 4px 10px rgba(0,0,0,0.15)';
            });
            
            wrapper.addEventListener('mouseleave', function() {
                this.querySelector('.conversation-item').style.transform = 'translateX(0)';
                this.querySelector('.conversation-avatar').style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
            });

            wrapper.addEventListener('mousedown', function() {
                this.style.transform = 'scale(0.98)';
            });
            
            wrapper.addEventListener('mouseup', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Initialisation de la carte (si elle est utilisée sur cette page)
        // La fonction initMap doit être définie globalement ou avant le chargement de la Google Maps API script.
        // Si vous n'utilisez pas la carte sur cette page, vous pouvez supprimer ce bloc.
        if (document.getElementById("map")) {
             // La fonction initMap est appelée par le script Google Maps API directement
             // via le paramètre `callback=initMap`.
             // Vous n'avez pas besoin de l'appeler explicitement ici.
        }
    });

    // Cette fonction doit être globale pour être appelée par le script Google Maps API
    function initMap() {
        const defaultLocation = { lat: 48.8566, lng: 2.3522 }; // Paris par défaut
        
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 12,
            center: defaultLocation,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
        });
        
        new google.maps.Marker({
            position: defaultLocation,
            map: map,
            title: "Localisation par défaut",
        });
        
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude,
                    };
                    
                    map.setCenter(userLocation);
                    new google.maps.Marker({
                        position: userLocation,
                        map: map,
                        title: "Votre position",
                        icon: {
                            url: "http://maps.google.com/mapfiles/ms/icons/red-dot.png" // Icône rouge pour la position de l'utilisateur
                        }
                    });
                },
                () => {
                    console.log("La géolocalisation a échoué");
                }
            );
        }
    }
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=VOTRE_CLE_API&callback=initMap&libraries=places" async defer></script>
@endpush