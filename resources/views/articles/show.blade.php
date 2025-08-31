@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row align-items-stretch">
        <div class="col-12 mb-4">
            <div class="card shadow-lg border-0 h-100 position-relative overflow-hidden rounded-4">
                @php
                    $hasPhotos = $article->photos->count() > 0;
                    $defaultImage = asset('images/default-article.png');
                @endphp

                @if($hasPhotos)
                    @if($article->photos->count() > 1)
                        <div id="articleImagesCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel">
                            <div class="carousel-inner h-100">
                                @foreach($article->photos as $index => $photo)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }} h-100">
                                        <img src="{{ $photo->url }}"
                                            alt="Photo de {{ $article->name }}"
                                            class="d-block w-100 h-100 object-fit-cover cursor-zoom"
                                            data-bs-toggle="modal"
                                            data-bs-target="#imageModal"
                                            onclick="showImageInModal('{{ $photo->url }}')">
                                    </div>
                                @endforeach
                            </div>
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
                        <img src="{{ $article->main_photo }}"
                             alt="Photo de {{ $article->name }}"
                             class="d-block w-100 h-100 object-fit-cover rounded-4 cursor-zoom"
                             data-bs-toggle="modal"
                             data-bs-target="#imageModal"
                             onclick="showImageInModal('{{ $article->main_photo }}')">
                    @endif
                @else
                    <div class="d-flex align-items-center justify-content-center h-100 bg-light rounded-4">
                        <img src="{{ $defaultImage }}"
                             alt="Aucune photo disponible"
                             class="img-fluid p-4"
                             style="max-height: 80%; object-fit: contain;">
                    </div>
                @endif
                
                {{-- Overlay pour le statut sur l'image --}}
                @if($article->is_sold)
                    <div class="position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill text-white shadow"
                         style="background-color: rgba(var(--bs-primary-rgb), 0.8);">
                        @if(strtolower($article->status->value) === 'shipped')
                            <i class="bi bi-truck me-1"></i> Article vendu et expédié
                        @else
                            <i class="bi bi-hourglass-split me-1"></i> Vente en cours
                        @endif
                    </div>
                @endif

                {{-- Bouton favori sur l'image --}}
                @auth
                    <form id="favorite-form-show" action="{{ route('articles.favorite', $article) }}" method="POST" class="position-absolute top-0 end-0 m-3 z-index-100">
                        @csrf
                        @if(auth()->user()->favoriteArticles->contains($article))
                            @method('DELETE')
                            <button type="submit" class="btn btn-lg btn-link text-danger p-0 animate__animated">
                                <i class="bi bi-heart-fill fs-1 heart-shadow"></i>
                            </button>
                        @else
                            <button type="submit" class="btn btn-lg btn-link text-white p-0 animate__animated">
                                <i class="bi bi-heart fs-1 heart-shadow"></i>
                            </button>
                        @endif
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 p-4 rounded-4">
                <div class="card-body d-flex flex-column">
                    <div class="mb-3">
                        {{-- Nom de l'article --}}
                        <h1 class="card-title display-5 fw-bold text-primary mb-2">{{ $article->name }}</h1>

                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            {{-- Prix --}}
                            <span class="badge bg-success fs-5 py-2 px-3 rounded-pill">
                                <i class="bi bi-currency-euro me-1"></i> {{ number_format($article->price, 2) }}
                            </span>
                            {{-- Ville --}}
                            @if($article->city)
                                <span class="badge bg-info text-dark fs-6 py-2 px-3 rounded-pill">
                                    <i class="bi bi-geo-alt me-1"></i> {{ $article->city->name }} ({{ $article->city->postal_code }})
                                </span>
                            @endif
                            {{-- Catégorie --}}
                            <span class="badge bg-primary fs-6 py-2 px-3 rounded-pill">{{ $article->category->name }}</span>
                        </div>
                    </div>

                    {{-- Boutons d'action --}}
 @php
    // Cette variable doit être passée par le contrôleur
    // Dans votre ArticlesController@show
    $existingConversation = Auth::check() ? App\Models\Conversation::where('article_id', $article->id)
        ->where(function($query) use ($article) {
            $query->where('user_one_id', Auth::id())->where('user_two_id', $article->user_id)
                  ->orWhere('user_one_id', $article->user_id)->where('user_two_id', Auth::id());
        })
        ->first() : null;

    // Définir la variable du destinataire si une conversation existe
    $recipientId = null;
    if ($existingConversation) {
        $recipientId = ($existingConversation->user_one_id === Auth::id()) 
                        ? $existingConversation->user_two_id 
                        : $existingConversation->user_one_id;
    }
@endphp
<div class="d-grid gap-2 d-md-flex justify-content-md-start mt-4">
    @auth
        @if(Auth::id() !== $article->user_id)
            @if($existingConversation)
                {{-- Bouton pour une conversation existante --}}
                <button type="button" class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#conversationModal" 
                        data-conversation-id="{{ $existingConversation->id }}" 
                        data-recipient-id="{{ $recipientId }}" 
                        data-article-id="{{ $article->id }}">
                    Reprendre la conversation
                </button>
            @else
                {{-- Bouton pour démarrer une nouvelle conversation --}}
                <button class="btn btn-primary flex-grow-1 btn-lg" 
                        data-bs-toggle="modal" 
                        data-bs-target="#messageModal" 
                        data-article-id="{{ $article->id }}">
                    <i class="bi bi-envelope-plus me-2"></i> Envoyer un message
                </button>
            @endif
            <button class="btn btn-outline-danger flex-grow-1 btn-lg" data-bs-toggle="modal" data-bs-target="#reportModal">
                <i class="bi bi-flag-fill me-2"></i> Signaler l'article
            </button>
        @else
            <button class="btn btn-secondary w-100 btn-lg" disabled>
                <i class="bi bi-shop me-2"></i> C'est votre article
            </button>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-primary flex-grow-1 btn-lg">
            <i class="bi bi-envelope-plus me-2"></i> Connectez-vous pour envoyer un message
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-danger flex-grow-1 btn-lg">
            <i class="bi bi-flag-fill me-2"></i> Connectez-vous pour signaler
        </a>
    @endauth
</div>

{{-- Ancien modal pour envoyer un nouveau message (si pas de conversation existante) --}}
@include('articles.partials.message_modal_new')

{{-- Nouveau modal pour afficher la conversation existante (réutilisable) --}}
@include('articles.partials.conversation_modal')
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-card-text me-2"></i>Description de l'article</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-secondary" style="white-space: pre-wrap;">{{ $article->description }}</p>
                </div>
            </div>
        </div>
          <h4>Partager cette annonce :</h4>
    <div class="d-flex align-items-center">
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
           class="btn btn-primary me-2"
           target="_blank"
           title="Partager sur Facebook">
           <i class="bi bi-facebook"></i> Facebook
        </a>

        <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
           class="btn btn-success me-2"
           target="_blank"
           title="Partager sur WhatsApp">
           <i class="bi bi-whatsapp"></i> WhatsApp
        </a>

        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}"
           class="btn btn-info me-2 text-white"
           target="_blank"
           title="Partager sur X (Twitter)">
           <i class="bi bi-twitter"></i> X (Twitter)
        </a>
    </div>
    </div>

    <hr class="my-5">

    @if($article->city && $article->city->latitude && $article->city->longitude)
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pin-map-fill me-2"></i>Localisation</h5>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: 350px; width: 100%; border-radius: 0 0 0.75rem 0.75rem;"></div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <hr class="my-5">

    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-fill me-2"></i>Informations sur le vendeur</h5>
                </div>
                <div class="card-body text-center py-4">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <a href="{{ route('users.show', $article->user->id) }}" class="text-decoration-none d-flex align-items-center">
                            <div class="avatar-circle bg-primary text-white me-3"
                                 style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ substr($article->user->name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="mb-0 text-dark fw-bold">
                                    {{ $article->user->name }}
                                    @if ($article->user->is_kyc_verified)
                                        <span class="badge bg-success" title="Compte vérifié">
                                            <i class="bi bi-patch-check-fill"></i> Vérifié
                                        </span>
                                    @endif
                                </h4>
                                <small class="text-muted">Membre depuis {{ $article->user->created_at->format('d/m/Y') }}</small>
                            </div>
                        </a>
                    </div>
                    
                    @if($article->telephone || $article->email)
                    <hr class="my-4">
                    <p class="text-muted mb-3">Contacter directement le vendeur :</p>
                    <div class="d-flex justify-content-center gap-5">
                        @if($article->telephone)
                        <div class="contact-option">
                            <button class="btn btn-outline-primary btn-lg rounded-circle p-4 animate__animated animate__headShake"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#phoneCollapse"
                                    aria-expanded="false"
                                    aria-controls="phoneCollapse">
                                <i class="bi bi-telephone fs-1"></i>
                            </button>
                            <div class="collapse mt-3" id="phoneCollapse">
                                <a href="tel:{{ $article->telephone }}" class="text-decoration-none fs-4 fw-bold text-dark">
                                    {{ $article->telephone }}
                                </a>
                            </div>
                            <small class="text-muted d-block mt-2">Afficher le numéro</small>
                        </div>
                        @endif

                        @if($article->email)
                        <div class="contact-option">
                            <button class="btn btn-outline-primary btn-lg rounded-circle p-4 animate__animated animate__headShake"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#emailCollapse"
                                    aria-expanded="false"
                                    aria-controls="emailCollapse">
                                <i class="bi bi-envelope fs-1"></i>
                            </button>
                            <div class="collapse mt-3" id="emailCollapse">
                                <a href="mailto:{{ $article->email }}" class="text-decoration-none fs-4 fw-bold text-dark">
                                    {{ $article->email }}
                                </a>
                            </div>
                            <small class="text-muted d-block mt-2">Afficher l'email</small>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="row mt-5">
        <div class="col-12 text-center">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-4 btn-return">
                <i class="bi bi-arrow-left me-2"></i> Retour aux articles
            </a>
        </div>
    </div>
</div>

{{-- SECTION DE COMPARAISON --}}
<div class="container py-5 similar-articles-section">
    <h2 class="text-center mb-4"><i class="bi bi-arrow-down-up me-2"></i>Annonces similaires</h2>
    
    @if($similarArticles->isEmpty())
        <div class="alert alert-info text-center" role="alert">
            Aucune autre annonce similaire n'a été trouvée.
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @foreach ($similarArticles as $similarArticle)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                        {{-- Indicateur "Mis en avant" --}}
                        @if($similarArticle->is_featured)
                            <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 z-index-100"><i class="bi bi-star-fill"></i> Mis en avant</span>
                        @endif

                        {{-- Image de l'article --}}
                        <div class="card-img-container" style="height: 200px;">
                            <img src="{{ $similarArticle->main_photo }}" class="card-img-top h-100 w-100 object-fit-cover" alt="Photo de {{ $similarArticle->name }}">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-truncate">{{ $similarArticle->name }}</h5>
                            <p class="card-text text-secondary mb-2">{{ Str::limit($similarArticle->description, 50) }}</p>
                            
                            {{-- Détails de l'article --}}
                            <div class="mt-auto">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-success py-2 px-3 rounded-pill me-2"><i class="bi bi-currency-euro me-1"></i> {{ number_format($similarArticle->price, 2) }}</span>
                                    <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $similarArticle->city ? $similarArticle->city->name : 'N/A' }}</small>
                                </div>
                                <div class="d-flex align-items-center text-muted mb-2">
                                    <i class="bi bi-tag me-1"></i>
                                    <small>{{ $similarArticle->category->name }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0 pb-3">
                            <a href="{{ route('articles.show', $similarArticle->id) }}" class="btn btn-primary w-100 rounded-pill"><i class="bi bi-eye me-2"></i>Voir l'annonce</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- MODALS --}}

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" class="img-fluid rounded" alt="Image agrandie" style="max-height: 90vh;">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            <form action="{{ route('messages.store') }}" method="POST">
                @csrf
                <input type="hidden" name="recipient_id" value="{{ $article->user_id }}">
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                
                <div class="modal-header bg-primary text-white rounded-top-3">
                    <h5 class="modal-title"><i class="bi bi-chat-dots me-2"></i> Envoyer un message à {{ $article->user->name }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="messageContent" class="form-label fw-bold">Votre message</label>
                        <textarea class="form-control" id="messageContent" name="content" rows="6" required
                                 placeholder="Bonjour, je suis intéressé par votre article '{{ $article->name }}'. Est-il toujours disponible ?"></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <i class="bi bi-send me-2"></i> Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Nouvelle Modale pour Signaler l'Article --}}
<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            <form id="reportArticleForm" action="{{ route('reports.store') }}" method="POST">
                @csrf
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                
                <div class="modal-header bg-danger text-white rounded-top-3">
                    <h5 class="modal-title"><i class="bi bi-flag-fill me-2"></i> Signaler l'article</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted">Veuillez nous indiquer la raison pour laquelle vous souhaitez signaler cet article. Votre signalement sera examiné par notre équipe.</p>
                    <div class="mb-3">
                        <label for="reportReason" class="form-label fw-bold">Raison du signalement</label>
                        <select class="form-select" id="reportReason" name="reason" required>
                            <option value="" selected disabled>Sélectionnez une raison</option>
                            <option value="fake_item">Article faux ou non-conforme</option>
                            <option value="inappropriate_content">Contenu inapproprié</option>
                            <option value="scam">Arnaque potentielle</option>
                            <option value="spam">Spam ou doublon</option>
                            <option value="illegal_item">Article illégal</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    <div class="mb-3"> 
                        <label for="reportDescription" class="form-label fw-bold">Détails (facultatif)</label>
                        <textarea class="form-control" id="reportDescription" name="description" rows="4"
                                 placeholder="Décrivez plus en détail la raison du signalement..."></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger rounded-pill">
                        <i class="bi bi-send me-2"></i> Envoyer le signalement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        @if($article->city && $article->city->latitude && $article->city->longitude)
            var map = L.map('map').setView([{{ $article->city->latitude }}, {{ $article->city->longitude }}], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            var marker = L.marker([{{ $article->city->latitude }}, {{ $article->city->longitude }}])
                .addTo(map)
                .bindPopup("<b>{{ $article->city->name }}</b><br>{{ $article->city->postal_code }}");

            marker.openPopup(); 

            $('#imageModal').on('shown.bs.modal', function() {
                map.invalidateSize();
            });
        @endif
    });

    function showImageInModal(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
    }

    document.getElementById('favorite-form-show')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const icon = form.querySelector('i');
        const url = form.action;
        let methodInput = form.querySelector('input[name="_method"]'); 
        let isFavorited = icon.classList.contains('bi-heart-fill'); 

        icon.classList.add('animate__animated', 'animate__heartBeat');

        let fetchMethod = 'POST';

        if (isFavorited) {
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }
            methodInput.value = 'DELETE';
        } else {
            if (methodInput) {
                methodInput.remove();
                methodInput = null;
            }
        }

        fetch(url, {
            method: fetchMethod, 
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: new FormData(form)
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => { throw new Error(text) });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                if (isFavorited) {
                    icon.classList.replace('bi-heart-fill', 'bi-heart');
                    icon.classList.replace('text-danger', 'text-white');
                    if (methodInput) methodInput.remove(); 
                } else {
                    icon.classList.replace('bi-heart', 'bi-heart-fill');
                    icon.classList.replace('text-white', 'text-danger');
                    if (!methodInput) {
                        methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';
                        form.appendChild(methodInput);
                    }
                }
            } else {
                console.error('API Error:', data.message || 'Unknown error');
                if (isFavorited) {
                    icon.classList.replace('bi-heart', 'bi-heart-fill');
                    icon.classList.replace('text-white', 'text-danger');
                } else {
                    icon.classList.replace('bi-heart-fill', 'bi-heart');
                    icon.classList.replace('text-danger', 'text-white');
                }
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            if (isFavorited) {
                icon.classList.replace('bi-heart', 'bi-heart-fill');
                icon.classList.replace('text-white', 'text-danger');
            } else {
                icon.classList.replace('bi-heart-fill', 'bi-heart');
                icon.classList.replace('text-danger', 'text-white');
            }
        })
        .finally(() => {
            setTimeout(() => {
                icon.classList.remove('animate__animated', 'animate__heartBeat');
            }, 500);
        });
    });

    document.querySelector('#messageModal form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoi...';
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                recipient_id: form.querySelector('input[name="recipient_id"]').value,
                article_id: form.querySelector('input[name="article_id"]').value,
                content: form.querySelector('textarea[name="content"]').value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Message envoyé',
                    text: 'Votre message a bien été envoyé !',
                    timer: 2000,
                    showConfirmButton: false
                });
                var messageModal = bootstrap.Modal.getInstance(document.getElementById('messageModal'));
                if (messageModal) messageModal.hide();
                form.reset();
            } else {
                Swal.fire('Erreur', data.message || 'Une erreur est survenue lors de l\'envoi du message.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('Erreur', 'Une erreur réseau est survenue. Veuillez réessayer.', 'error');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-send me-2"></i> Envoyer le message';
        });
    });

    const reportReasonSelect = document.getElementById('reportReason');
    const otherReasonGroup = document.getElementById('otherReasonGroup');

    reportReasonSelect.addEventListener('change', function() {
        if (this.value === 'other') {
            otherReasonGroup.style.display = 'block';
        } else {
            otherReasonGroup.style.display = 'none';
        }
    });

    document.getElementById('reportArticleForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoi...';

        const formData = {
            article_id: form.querySelector('input[name="article_id"]').value,
            reason: form.querySelector('select[name="reason"]').value,
            description: form.querySelector('textarea[name="description"]').value
        };
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        })
        .then(response => {
            return response.json().then(data => {
                data.status = response.status; 
                data.ok = response.ok;
                return data;
            });
        })
        .then(data => {
            if (data.ok) {
                Swal.fire({
                    icon: 'success',
                    title: 'Signalement envoyé',
                    text: 'Merci ! Votre signalement a bien été enregistré et sera examiné.',
                    timer: 2500,
                    showConfirmButton: false
                });
                var reportModal = bootstrap.Modal.getInstance(document.getElementById('reportModal'));
                if (reportModal) reportModal.hide();
                form.reset();
            } else {
                Swal.fire('Erreur', data.message || 'Une erreur est survenue lors de l\'envoi du signalement.', 'error');
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            let errorMessage = 'Une erreur réseau est survenue. Veuillez réessayer.';
            if (error instanceof SyntaxError) {
                errorMessage = 'Erreur: Réponse inattendue du serveur. Peut-être pas du JSON.';
            } else if (error.message) {
                errorMessage = error.message;
            }
            Swal.fire('Erreur', errorMessage, 'error');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-send me-2"></i> Envoyer le signalement';
        });
    });

    // Code pour la modal de conversation
    document.addEventListener("DOMContentLoaded", function () {
        const conversationModal = document.getElementById('conversationModal');
        const replyForm = document.getElementById('replyForm');
        const modalBody = document.getElementById('conversationBody');
        let pollingInterval = null;
        
        let lastFetchedMessageId = 0; 

        if (conversationModal && replyForm) {
            function appendMessage(message) {
                const isSender = message.sender.id === {{ auth()->id() }};
                const justifyClass = isSender ? 'justify-content-end' : 'justify-content-start';
                const bgClass = isSender ? 'bg-primary text-white' : 'bg-light';
                const timeClass = isSender ? 'text-white-50' : 'text-muted';

                const messageHtml = `
                    <div class="d-flex ${justifyClass} mb-3">
                        <div class="${bgClass} p-2 rounded chat-message ${isSender ? 'chat-sent' : 'chat-received'}">
                            ${message.content}
                            <div class="small ${isSender ? 'text-end' : 'text-start'} mt-1 ${timeClass}">
                                <span class="me-1">${message.created_at_formatted}</span>
                            </div>
                        </div>
                    </div>
                `;
                modalBody.insertAdjacentHTML('beforeend', messageHtml);
            }
            
            function scrollChatToBottom() {
                if (modalBody) {
                    modalBody.scrollTop = modalBody.scrollHeight;
                }
            }
            
            function fetchNewMessages(conversationId) {
                fetch(`/api/messages/conversation/${conversationId}?last_message_id=${lastFetchedMessageId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.messages.length > 0) {
                            data.messages.forEach(msg => appendMessage(msg));
                            lastFetchedMessageId = data.messages[data.messages.length - 1].id;
                            scrollChatToBottom();
                        }
                    })
                    .catch(error => console.error('Erreur de récupération des nouveaux messages:', error));
            }

            conversationModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const conversationId = button.getAttribute('data-conversation-id');
                const recipientId = button.getAttribute('data-recipient-id');
                const articleId = button.getAttribute('data-article-id');

                let conversationIdInput = replyForm.querySelector('#replyConversationId');
                conversationIdInput.value = conversationId;

                let recipientInput = replyForm.querySelector('input[name="recipient_id"]');
                if (!recipientInput) {
                    recipientInput = document.createElement('input');
                    recipientInput.type = 'hidden';
                    recipientInput.name = 'recipient_id';
                    replyForm.appendChild(recipientInput);
                }
                recipientInput.value = recipientId;

                let articleInput = replyForm.querySelector('input[name="article_id"]');
                if (!articleInput) {
                    articleInput = document.createElement('input');
                    articleInput.type = 'hidden';
                    articleInput.name = 'article_id';
                    replyForm.appendChild(articleInput);
                }
                articleInput.value = articleId;

                modalBody.innerHTML = '<div class="text-center text-muted">Chargement des messages...</div>';

                fetch(`/api/messages/conversation/${conversationId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            modalBody.innerHTML = '';
                            lastFetchedMessageId = 0; 
                            if (data.messages.length > 0) {
                                data.messages.forEach(message => appendMessage(message));
                                lastFetchedMessageId = data.messages[data.messages.length - 1].id;
                            } else {
                                modalBody.innerHTML = '<div class="text-center text-muted">Aucun message dans cette conversation.</div>';
                            }
                            scrollChatToBottom();
                            pollingInterval = setInterval(() => fetchNewMessages(conversationId), 3000);
                        } else {
                            modalBody.innerHTML = `<div class="text-center text-danger">Erreur: ${data.error}</div>`;
                        }
                    })
                    .catch(error => {
                        console.error('Erreur de chargement des messages:', error);
                        modalBody.innerHTML = '<div class="text-center text-danger">Une erreur s\'est produite. Veuillez réessayer.</div>';
                    });
            });

            conversationModal.addEventListener('hidden.bs.modal', function () {
                clearInterval(pollingInterval);
            });

            replyForm.addEventListener('submit', function (event) {
                event.preventDefault();

                const form = this;
                const formData = new FormData(form);
                const submitButton = form.querySelector('button[type="submit"]');
                const originalButtonText = submitButton.innerHTML;

                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoi...';

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        appendMessage(data.message);
                        form.reset();
                        lastFetchedMessageId = data.message.id;
                        scrollChatToBottom();
                    } else {
                        const errorMessage = data.errors ? Object.values(data.errors).flat().join(' ') : data.message;
                        alert('Erreur lors de l\'envoi du message: ' + errorMessage);
                    }
                })
                .catch(error => {
                    console.error('Erreur de l\'envoi du message:', error);
                    alert('Une erreur s\'est produite. Veuillez réessayer.');
                })
                .finally(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalButtonText;
                });
            });
        }
    });
</script>
@endpush
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    /* Général */
    body {
        background-color: #f8f9fa; /* Fond léger */
    }
    .container {
        max-width: 1300px; /* Conteneur un peu plus large */
    }

    /* Cartes */
    .card.shadow-lg {
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important; /* Ombre plus prononcée */
    }
    .card.rounded-4 {
        border-radius: 1.5rem !important; /* Bords très arrondis */
    }

    /* Section Image */
    /* La colonne col-12 s'assure qu'elle prend toute la largeur disponible */
    .card.h-100 {
        height: 100% !important; /* Remplit la hauteur de la colonne */
    }
    .carousel-item.h-100 {
        height: 100%;
    }
    .object-fit-cover {
        object-fit: cover;
    }
    .cursor-zoom {
        cursor: zoom-in;
        transition: transform 0.3s ease, filter 0.3s ease;
    }
    .cursor-zoom:hover {
        transform: scale(1.02); /* Zoom léger au survol */
        filter: brightness(0.9); /* Légère diminution de luminosité */
    }
    .carousel-control-prev, .carousel-control-next {
        background-color: rgba(0, 0, 0, 0.4); /* Plus sombre */
        width: 45px; /* Plus petit */
        height: 45px;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.7;
        transition: opacity 0.3s;
    }
    .carousel-control-prev:hover, .carousel-control-next:hover {
        opacity: 1; /* Pleine opacité au survol */
    }
    .carousel-control-prev-icon, .carousel-control-next-icon {
        width: 1.5rem; /* Icônes plus petites */
        height: 1.5rem;
    }

    /* Favori sur l'image */
    .z-index-100 {
        z-index: 100; /* Assure que le bouton est au-dessus de l'image */
    }
    .heart-shadow {
        text-shadow: 0 0 5px rgba(0,0,0,0.5); /* Ombre pour la visibilité sur l'image */
    }
    .btn-link .bi {
        transition: transform 0.3s ease, color 0.3s ease;
    }
    .btn-link .bi:hover {
        transform: scale(1.1);
    }
    .animate__heartBeat {
        animation-duration: 0.5s;
    }

    /* Badges */
    .badge.rounded-pill {
        padding: 0.6em 1.2em; /* Plus de padding */
        font-weight: 600; /* Plus gras */
    }

    /* Avatar Vendeur */
    .avatar-circle {
        border-radius: 50%;
        min-width: 60px; /* Taille fixe */
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        background: linear-gradient(45deg, var(--bs-primary), var(--bs-info)); /* Dégradé stylé */
        box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), 0.3); /* Bordure lumineuse */
        transition: transform 0.2s ease;
        color: white; /* Pour s'assurer que le texte de l'avatar est blanc */
    }
    .avatar-circle:hover {
        transform: translateY(-3px);
    }

    /* Boutons de Contact Circulaires */
    .contact-option .btn-outline-primary.rounded-circle {
        width: 80px; /* Plus grands */
        height: 80px;
        font-size: 2rem;
        border: 2px solid var(--bs-primary);
        color: var(--bs-primary);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .contact-option .btn-outline-primary.rounded-circle:hover {
        background-color: var(--bs-primary);
        color: white;
        box-shadow: 0 0 15px rgba(var(--bs-primary-rgb), 0.5); /* Ombre au survol */
        transform: translateY(-5px); /* Léger déplacement vers le haut */
    }
    .animate__headShake {
        animation-duration: 1.5s;
        animation-iteration-count: 1; /* Joue une seule fois au chargement */
    }
    .contact-option .collapse {
        margin-top: 10px;
    }

    /* Boutons Généraux */
    .btn-lg.rounded-pill {
        padding: 0.75rem 2rem;
        font-size: 1.1rem;
    }
    .btn-message, .btn-report, .btn-return {
        transition: all 0.3s ease;
    }
    .btn-message:hover, .btn-report:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    .btn-return {
        font-weight: 600;
        border: 2px solid var(--bs-secondary);
        color: var(--bs-secondary);
        background-color: transparent;
    }
    .btn-return:hover {
        background-color: var(--bs-secondary);
        color: white;
        transform: translateX(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    /* Styles pour les deux boutons côte à côte */
    .d-grid.gap-2.d-md-flex {
        gap: 1rem !important; /* Espacement entre les boutons */
    }
    .flex-grow-1 {
        flex-grow: 1; /* Permet aux boutons de prendre la largeur disponible */
    }

    /* Modals */
    #imageModal .modal-content {
        background-color: rgba(0, 0, 0, 0.9); /* Fond presque noir pour l'image */
        border: none;
    }
    #imageModal .modal-header .btn-close-white {
        filter: invert(1); /* Bouton blanc pour contraste */
    }
    #imageModal .modal-body {
        padding: 1rem;
    }
    #modalImage {
        width: 100%;
        height: auto;
        max-height: 85vh; /* Limite la hauteur de l'image agrandie */
        object-fit: contain; /* L'image s'ajuste sans être coupée */
    }

    #messageModal .modal-content, #reportModal .modal-content {
        border-radius: 1rem;
    }
    #messageModal .modal-header, #reportModal .modal-header {
        border-bottom: none;
    }
    #messageModal .modal-footer, #reportModal .modal-footer {
        border-top: none;
    }
    #messageModal textarea, #reportModal textarea, #reportModal select {
        min-height: 100px; /* Hauteur min pour les textareas */
        resize: vertical;
        border-radius: 0.75rem;
    }
    #reportModal textarea {
        min-height: 120px;
    }
</style>
@endpush