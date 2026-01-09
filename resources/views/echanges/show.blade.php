@extends('layouts.app4')

@section('content')
@php
    use App\Enums\EchangeStatus;
@endphp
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
            <div class="ms-auto mb-2">
    @switch($echange->status)
        {{-- CAS : VENDU (SOLD) --}}
        @case(EchangeStatus::SOLD)
            <span class="badge bg-danger" style="font-size: 0.8rem;">
                <i class="bi bi-cart-check"></i> Article vendu
            </span>
            @break

        {{-- CAS : RÉSERVÉ (RESERVED) --}}
        @case(EchangeStatus::RESERVED)
            <span class="badge bg-info text-dark" style="font-size: 0.8rem;">
                <i class="bi bi-bookmark-fill"></i> Réservé
            </span>
            @break

        {{-- CAS : ÉCHANGÉ ou TERMINÉ (EXCHANGED / COMPLETED) --}}
        @case(EchangeStatus::EXCHANGED)
        @case(EchangeStatus::COMPLETED)
            <span class="badge bg-success" style="font-size: 0.8rem;">
                <i class="bi bi-check-circle-fill"></i> {{ $echange->status->label() }}
            </span>
            @break

        {{-- CAS : EN ATTENTE (PENDING) --}}
        @case(EchangeStatus::PENDING)
            <span class="badge bg-warning text-dark" style="font-size: 0.8rem;">
                <i class="bi bi-clock-history"></i> En attente
            </span>
            @break

        {{-- CAS : RETIRÉ (RETIRED) --}}
        @case(EchangeStatus::RETIRED)
            <span class="badge bg-secondary" style="font-size: 0.8rem;">
                <i class="bi bi-x-circle"></i> Retiré
            </span>
            @break

        {{-- PAR DÉFAUT : DISPONIBLE ou AUTRE --}}
        @default
            @if($echange->status === EchangeStatus::AVAILABLE)
                <span class="badge bg-primary" style="font-size: 0.8rem;">
                    <i class="bi bi-check-lg"></i> Disponible
                </span>
            @endif
    @endswitch
</div>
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
@php
   
    $existingConversation = null;
    $recipientId = null;

    if (Auth::check()) {
        $existingConversation = App\Models\Conversation::where('echange_id', $echange->id) // Changement ici: echange_id
            ->where(function($query) use ($echange) {
                $query->where('user_one_id', Auth::id())->where('user_two_id', $echange->user_id)
                    ->orWhere('user_one_id', $echange->user_id)->where('user_two_id', Auth::id());
            })
            ->first();

        // Définir la variable du destinataire si une conversation existe
        if ($existingConversation) {
            $recipientId = ($existingConversation->user_one_id === Auth::id()) 
                                ? $existingConversation->user_two_id 
                                : $existingConversation->user_one_id;
        }
    }
@endphp
<div class="d-grid gap-2 d-md-flex justify-content-md-start mt-4">
    @auth
        {{-- Vérifiez que l'utilisateur connecté n'est pas le propriétaire de l'échange --}}
        @if(Auth::id() !== $echange->user_id) {{-- Changement ici: $echange->user_id --}}
            @if($existingConversation)
                {{-- Bouton pour une conversation existante --}}
                <button type="button" class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#conversationModal" 
                        data-conversation-id="{{ $existingConversation->id }}" 
                        data-recipient-id="{{ $recipientId }}" 
                        data-echange-id="{{ $echange->id }}"> {{-- Changement ici: data-echange-id --}}
                    Reprendre la conversation
                </button>
            @else
                {{-- Bouton pour démarrer une nouvelle conversation --}}
    {{-- Bouton pour démarrer une nouvelle conversation sur un échange --}}
<button class="btn btn-primary flex-grow-1 btn-lg" 
        data-bs-toggle="modal" 
        data-bs-target="#messageModal" 
        data-recipient-id="{{ $echange->user_id }}" 
        data-echange-id="{{ $echange->id }}"
        data-echange-name="{{ $echange->name }}"> {{-- Ajout du nom de l'échange --}}
    <i class="bi bi-envelope-plus me-2"></i> Envoyer un message pour l'échange
</button>
            @endif
        @else
            {{-- Message ou action pour le propriétaire de l'échange --}}
            <button class="btn btn-secondary flex-grow-1 btn-lg" disabled>
                C'est votre échange
            </button>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-primary flex-grow-1 btn-lg">
            <i class="bi bi-envelope-plus me-2"></i> Connectez-vous pour envoyer un message
        </a>
    @endauth
</div>
            <div class="mb-4">
                <p class="lead">{{ $echange->description }}</p>
            </div>
            
   <h4>Partager cette annonce :</h4>
        <div class="d-flex align-items-center">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
               class="btn btn-primary me-2"
               target="_blank"
               title="Partager sur Facebook">
               <i class="bi bi-facebook"></i> Facebook
            </a>
            <a href="https://api.whatsapp.com/send?text={{ urlencode($echange->name . ' - ' . url()->current()) }}"
               class="btn btn-success me-2"
               target="_blank"
               title="Partager sur WhatsApp">
               <i class="bi bi-whatsapp"></i> WhatsApp
            </a>
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($echange->title) }}"
               class="btn btn-info me-2 text-white"
               target="_blank"
               title="Partager sur X (Twitter)">
               <i class="bi bi-twitter"></i> X (Twitter)
            </a>
        </div>
      

    </div>

    <!-- Section coordonnées en bas de page -->
    <div class="col-12">
          <div>
            <!-- Carte de localisation -->
            @if($echange->city && $echange->city->latitude && $echange->city->longitude)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Localisation</h5>
                </div>
                <div class="card-body p-0">
                  <div id="map" style="height: 350px; width: 100%; border-radius: 0 0 0.75rem 0.75rem;"></div>
                </div>
            </div>
            @endif
        </div>
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white rounded-top-4 py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-fill me-2"></i>Informations sur le vendeur</h5>
            </div>
            <div class="card-body py-4">
                <div class="row align-items-center">
                    <!-- Profil du vendeur (gauche) -->
                    <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                            <a href="{{ route('users.select', $echange->user->id) }}" class="text-decoration-none d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-3"
                                     style="width: 80px; height: 80px; font-size: 2rem;">
                                    {{ substr($echange->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="mb-0 text-dark fw-bold">
                                        {{ $echange->user->name }}
                                        @if ($echange->user->is_kyc_verified)
                                            <span class="badge bg-success" title="Compte vérifié">
                                                <i class="bi bi-patch-check-fill"></i> Vérifié
                                            </span>
                                        @endif
                                    </h4>
                                    <small class="text-muted">Membre depuis {{ $echange->user->created_at->format('d/m/Y') }}</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Bouton de contact (droite) -->
                    @if($echange->telephone || $echange->email)
                    <div class="col-md-6 text-center">
                        <p class="text-muted mb-3">Contacter directement le vendeur :</p>
                        <div class="contact-option">
                            <button class="btn btn-outline-primary btn-lg rounded-pill px-4 py-3 animate__animated animate__headShake"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#contactCollapse"
                                    aria-expanded="false"
                                    aria-controls="contactCollapse">
                                <i class="bi bi-chat-dots-fill me-2"></i>Contacter le vendeur
                            </button>
                            <div class="collapse mt-4" id="contactCollapse">
                                <div class="contact-details">
                                    @if($echange->telephone)
                                    <div class="mb-3">
                                        <p class="mb-1 text-muted"><i class="bi bi-telephone me-2"></i>Téléphone :</p>
                                        <a href="tel:{{ $echange->telephone }}" class="text-decoration-none fs-5 fw-bold text-dark d-block">
                                            {{ $echange->telephone }}
                                        </a>
                                    </div>
                                    @endif
                                    
                                    @if($echange->email)
                                    <div>
                                        <p class="mb-1 text-muted"><i class="bi bi-envelope me-2"></i>Email :</p>
                                        <a href="mailto:{{ $echange->email }}" class="text-decoration-none fs-5 fw-bold text-dark d-block">
                                            {{ $echange->email }}
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">Cliquez pour afficher les coordonnées</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bouton de signalement déplacé sous les infos du vendeur --}}
    <div class="row mt-3">
        <div class="col-12">
            
            @auth
                @if(Auth::id() !== $echange->user_id)
                   <button class="btn btn-outline-danger w-100 btn-lg rounded-pill" data-bs-toggle="modal" data-bs-target="#reportEchangeModal">
    <i class="bi bi-flag-fill me-2"></i> Signaler l'annonce
</button>
                @else
                    {{-- Le bouton de signalement n'apparaît pas si c'est votre propre article --}}
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-danger w-100 btn-lg">
                    <i class="bi bi-flag-fill me-2"></i> Connectez-vous pour signaler
                </a>
            @endauth
            
        </div>

    </div>



{{-- SECTION DES ANNONCES SIMILAIRES --}}
<div class="container py-5 similar-echanges-section">
    <h2 class="text-center mb-4"><i class="bi bi-arrow-down-up me-2"></i>Annonces similaires</h2>

    @if($similarEchanges->isEmpty())
        <div class="alert alert-info text-center" role="alert">
            Aucune autre annonce similaire n'a été trouvée.
        </div>
    @else
        {{-- Desktop : 4 colonnes fixes --}}
        <div class="d-none d-lg-block">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                @foreach ($similarEchanges as $similarEchange)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden card-hover">
                            {{-- Si vous avez un champ 'is_featured' dans le modèle Echange, décommentez ceci --}}
                            {{-- @if($similarEchange->is_featured)
                                <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 z-index-100">
                                    <i class="bi bi-star-fill"></i> Mis en avant
                                </span>
                            @endif --}}

                      <div class="card-img-container position-relative" style="height: 160px;">
    <a href="{{ route('echanges.show', $similarEchange->id) }}" class="text-decoration-none text-dark">
        {{-- Vérifie s'il y a une photo et qu'elle a bien une URL --}}
        @if($similarEchange->photos->isNotEmpty() && !empty($similarEchange->photos->first()->url))
            <img 
                src="{{ $similarEchange->photos->first()->url }}" 
                class="card-img-top h-100 w-100 object-fit-cover" 
                alt="Photo de {{ $similarEchange->name }}">
        @else
            <img 
                src="{{ asset('images/default-image.jpg') }}" 
                class="card-img-top h-100 w-100 object-fit-cover" 
                alt="Image par défaut pour {{ $similarEchange->name }}">
        @endif
    </a>
</div>


                            <div class="card-body d-flex flex-column">
                                <a href="{{ route('echanges.show', $similarEchange->id) }}" class="text-decoration-none text-dark">
                                    <h5 class="card-title fw-bold text-truncate">{{ $similarEchange->name }}</h5>
                                </a>
                             
                                <div class="mt-auto">
                                    <div class="d-flex align-items-center mb-2">
                                        {{-- Si vous avez un champ 'price', décommentez ceci --}}
                                        {{-- <span class="badge bg-success py-2 px-3 rounded-pill me-2">
                                            <i class="bi bi-currency-euro me-1"></i> {{ number_format($similarEchange->price, 2) }}
                                        </span> --}}
                                        <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $similarEchange->city->name ?? 'N/A' }}</small>
                                    </div>
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="bi bi-tag me-1"></i>
                                        <small>{{ $similarEchange->category->name }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 pt-0 pb-3">
                                <a href="{{ route('echanges.show', $similarEchange->id) }}" class="btn btn-primary w-100 rounded-pill">
                                    <i class="bi bi-eye me-2"></i>Voir l'annonce
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Mobile : carrousel horizontal (scroll pour voir le reste) --}}
        <div class="d-lg-none">
            <div class="d-flex overflow-auto gap-3 pb-3">
                @foreach ($similarEchanges as $similarEchange)
                    <div class="flex-shrink-0" style="width: 25%; min-width: 150px;">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden card-hover">
                         

                         <div class="card-img-container position-relative" style="height: 160px;">
    <a href="{{ route('echanges.show', $similarEchange->id) }}" class="text-decoration-none text-dark">
        {{-- Vérifie s'il y a une photo et qu'elle a bien une URL --}}
        @if($similarEchange->photos->isNotEmpty() && !empty($similarEchange->photos->first()->url))
            <img 
                src="{{ $similarEchange->photos->first()->url }}" 
                class="card-img-top h-100 w-100 object-fit-cover" 
                alt="Photo de {{ $similarEchange->name }}">
        @else
            <img 
                src="{{ asset('images/default-image.jpg') }}" 
                class="card-img-top h-100 w-100 object-fit-cover" 
                alt="Image par défaut pour {{ $similarEchange->name }}">
        @endif
    </a>
</div>


                            <div class="card-body d-flex flex-column">
                                <a href="{{ route('echanges.show', $similarEchange->id) }}" class="text-decoration-none text-dark">
                                    <h6 class="card-title fw-bold text-truncate">{{ $similarEchange->name }}</h6>
                                </a>
                               
                                <div class="mt-auto">
                                    <div class="d-flex align-items-center mb-2">
                                        {{-- Si vous avez un champ 'price', décommentez ceci --}}
                                        {{-- <small class="text-muted"><i class="bi bi-currency-euro me-1"></i> {{ number_format($similarEchange->price, 2) }}</small> --}}
                                        <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $similarEchange->city->name ?? 'N/A' }}</small>
                                    </div>
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="bi bi-tag me-1"></i>
                                        <small>{{ $similarEchange->category->name }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 pt-0 pb-3">
                                <a href="{{ route('echanges.show', $similarEchange->id) }}" class="btn btn-primary w-100 rounded-pill">
                                    <i class="bi bi-eye me-2"></i>Voir
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>


</div>
<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            {{-- L'action du formulaire pointera vers la nouvelle route pour les échanges --}}
            <form action="{{ route('messages.exchange_store') }}" method="POST" id="messageExchangeForm">
                @csrf
                {{-- Ces champs seront mis à jour par JavaScript --}}
                <input type="hidden" name="recipient_id" id="modalRecipientId">
                <input type="hidden" name="echange_id" id="modalEchangeId">
                
                <div class="modal-header bg-primary text-white rounded-top-3">
                    <h5 class="modal-title"><i class="bi bi-chat-dots me-2"></i> Envoyer un message pour l'échange <span id="modalEchangeName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="messageContent" class="form-label fw-bold">Votre message</label>
                        <textarea class="form-control" id="messageContent" name="content" rows="6" required
                                  placeholder="Bonjour, je suis intéressé par votre échange. Est-il toujours disponible ?"></textarea>
                    </div>
                     {{-- Option pour l'attachement --}}
                    <div class="mb-3">
                        <label for="attachment" class="form-label">Ajouter une pièce jointe (optionnel)</label>
                        <input class="form-control" type="file" id="attachment" name="attachment_path" accept="image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                    </div>
                    <div id="modal-error-message" class="alert alert-danger d-none mt-3"></div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill" id="sendMessageButton">
                        <i class="bi bi-send me-2"></i> Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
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
     
</div>

{{-- Nouvelle Modale pour Signaler l'Article --}}
{{-- Modale pour Signaler un Echange (utilisant l'ID de l'échange) --}}
<div class="modal fade" id="reportEchangeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            <form id="reportEchangeForm" action="{{ route('reports.store') }}" method="POST">
                @csrf
                {{-- CORRECTION ICI : C'est un échange, donc on utilise echange_id --}}
                <input type="hidden" name="echange_id" value="{{ $echange->id }}"> 
                {{-- Laissez article_id vide ou omettez-le pour ce formulaire d'échange --}}
                <input type="hidden" name="article_id" value=""> 
                
                <div class="modal-header bg-danger text-white rounded-top-3">
                    <h5 class="modal-title"><i class="bi bi-flag-fill me-2"></i> Signaler l'échange</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted">Veuillez nous indiquer la raison pour laquelle vous souhaitez signaler cet échange. Votre signalement sera examiné par notre équipe.</p>
                    <div class="mb-3">
                        <label for="reportReasonEchange" class="form-label fw-bold">Raison du signalement</label>
                        <select class="form-select" id="reportReasonEchange" name="reason" required>
                            <option value="" selected disabled>Sélectionnez une raison</option>
                            <option value="fake_item">Échange faux ou non-conforme</option>
                            <option value="inappropriate_content">Contenu inapproprié</option>
                            <option value="scam">Arnaque potentielle</option>
                            <option value="spam">Spam ou doublon</option>
                            <option value="illegal_item">Échange illégal</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    <div class="mb-3"> 
                        <label for="reportDescriptionEchange" class="form-label fw-bold">Détails (facultatif)</label>
                        <textarea class="form-control" id="reportDescriptionEchange" name="description" rows="4"
                                 placeholder="Décrivez plus en détail la raison du signalement..."></textarea>
                    </div>
                    <div id="report-modal-echange-message" class="alert d-none mt-3"></div> {{-- NOUVEAU ID pour messages --}}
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
    var messageModal = document.getElementById('messageModal');
    if (messageModal) {
        messageModal.addEventListener('show.bs.modal', function (event) {
            // Bouton qui a déclenché la modal
            var button = event.relatedTarget; 

            // Extraire les informations des attributs data-* du bouton
            var recipientId = button.getAttribute('data-recipient-id');
            var echangeId = button.getAttribute('data-echange-id');
            var echangeName = button.getAttribute('data-echange-name');

            // Mettre à jour les champs du formulaire dans la modal
            var modalRecipientId = messageModal.querySelector('#modalRecipientId');
            var modalEchangeId = messageModal.querySelector('#modalEchangeId');
            var modalEchangeName = messageModal.querySelector('#modalEchangeName');
            var messageContent = messageModal.querySelector('#messageContent');
            var modalForm = messageModal.querySelector('#messageExchangeForm');
            var modalErrorMessage = messageModal.querySelector('#modal-error-message');

            modalRecipientId.value = recipientId;
            modalEchangeId.value = echangeId;
            modalEchangeName.textContent = echangeName; // Met à jour le titre
            messageContent.placeholder = `Bonjour, je suis intéressé par votre échange '${echangeName}'. Est-il toujours disponible ?`;
            modalErrorMessage.classList.add('d-none'); // Cacher les erreurs précédentes

            // Écouter la soumission du formulaire via AJAX
            modalForm.addEventListener('submit', function(e) {
                e.preventDefault(); // Empêche la soumission normale du formulaire
                
                var formData = new FormData(this);
                var submitButton = messageModal.querySelector('#sendMessageButton');
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoi...';

                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest', // Important pour Laravel qui vérifie les requêtes AJAX
                    },
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(({ status, body }) => {
                    if (status >= 200 && status < 300) {
                        // Message envoyé avec succès
                        alert('Message envoyé avec succès !');
                        messageModal.querySelector('#messageContent').value = ''; // Vider le textarea
                        messageModal.querySelector('#attachment').value = ''; // Vider le champ d'upload
                        var bsModal = bootstrap.Modal.getInstance(messageModal);
                        if (bsModal) {
                            bsModal.hide(); // Fermer la modal
                        }
                        // Optionnel: rafraîchir la page ou mettre à jour l'UI
                        // window.location.reload(); 
                    } else {
                        // Erreur lors de l'envoi
                        modalErrorMessage.textContent = body.error || 'Une erreur est survenue lors de l\'envoi.';
                        modalErrorMessage.classList.remove('d-none');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    modalErrorMessage.textContent = 'Une erreur réseau est survenue.';
                    modalErrorMessage.classList.remove('d-none');
                })
                .finally(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="bi bi-send me-2"></i> Envoyer le message';
                });
            });
        });

        // Réinitialiser le formulaire lorsque le modal est complètement caché
        messageModal.addEventListener('hidden.bs.modal', function () {
            const form = this.querySelector('#messageExchangeForm');
            form.reset(); // Réinitialiser tous les champs du formulaire
            form.removeEventListener('submit', arguments.callee); // Supprimer l'écouteur pour éviter les doublons
        });
    }
});
    // Initialisation de la carte
     document.addEventListener("DOMContentLoaded", function () {
        @if($echange->city && $echange->city->latitude && $echange->city->longitude)
            var map = L.map('map').setView([{{ $echange->city->latitude }}, {{ $echange->city->longitude }}], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            var marker = L.marker([{{ $echange->city->latitude }}, {{ $echange->city->longitude }}])
                .addTo(map)
                .bindPopup("<b>{{ $echange->city->name }}</b><br>{{ $echange->city->postal_code }}");

            marker.openPopup(); 

            $('#imageModal').on('shown.bs.modal', function() {
                map.invalidateSize();
            });
        @endif
    });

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
 var reportEchangeModal = document.getElementById('reportEchangeModal');
    if (reportEchangeModal) {
        // Gérer la soumission du formulaire de signalement d'échange via AJAX
        reportEchangeModal.querySelector('#reportEchangeForm').addEventListener('submit', function (e) {
            e.preventDefault();

            let form = e.target;
            let formData = new FormData(form);
            let reportMessageDiv = reportEchangeModal.querySelector('#report-modal-echange-message'); // Utiliser le bon ID pour le message

            reportMessageDiv.classList.add('d-none');
            reportMessageDiv.classList.remove('alert-success', 'alert-danger');
            reportMessageDiv.textContent = '';

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(({ status, body }) => {
                if (status >= 200 && status < 300) {
                    reportMessageDiv.classList.remove('d-none');
                    reportMessageDiv.classList.add('alert-success');
                    reportMessageDiv.textContent = body.message;
                    setTimeout(() => {
                        var bootstrapModal = bootstrap.Modal.getInstance(reportEchangeModal);
                        if (bootstrapModal) bootstrapModal.hide();
                    }, 2000);
                } else {
                    reportMessageDiv.classList.remove('d-none');
                    reportMessageDiv.classList.add('alert-danger');
                    if (status === 409) {
                        reportMessageDiv.textContent = body.message;
                    } else if (status === 422 && body.errors) {
                        let errorMessages = Object.values(body.errors).flat().join('<br>');
                        reportMessageDiv.innerHTML = errorMessages;
                    } else {
                        reportMessageDiv.textContent = body.message || 'Une erreur inattendue est survenue.';
                    }
                }
            })
            .catch(error => {
                reportMessageDiv.classList.remove('d-none');
                reportMessageDiv.classList.add('alert-danger');
                reportMessageDiv.textContent = 'Erreur réseau ou du serveur.';
                console.error('Error:', error);
            });
        });
    }

</script>
@endpush

@push('styles')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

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
