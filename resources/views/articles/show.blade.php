@extends('layouts.app3')

@section('content')
<div class="container py-5">
    {{-- La structure principale est maintenant en deux colonnes : Image et Infos --}}
    <div class="row g-4 mb-5">
        
        {{-- COLONNE 1 : IMAGE (Photo et Carrousel) --}}
        <div class="col-lg-6 col-12">
            <div class="card shadow-lg border-0 h-100 position-relative overflow-hidden rounded-4">
                @php
                    $hasPhotos = $article->photos->count() > 0;
                    $defaultImage = asset('images/default-article.png');
                @endphp

                <div class="image-area h-100" style="min-height: 350px;"> {{-- Ajout d'une hauteur minimale pour les petites images --}}
                    @if($hasPhotos)
                        @if($article->photos->count() > 1)
                            {{-- CAROUSEL pour plusieurs photos --}}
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
                            {{-- IMAGE UNIQUE --}}
                            <img src="{{ $article->main_photo }}"
                                alt="Photo de {{ $article->name }}"
                                class="d-block w-100 h-100 object-fit-cover rounded-4 cursor-zoom"
                                data-bs-toggle="modal"
                                data-bs-target="#imageModal"
                                onclick="showImageInModal('{{ $article->main_photo }}')">
                        @endif
                    @else
                        {{-- AUCUNE PHOTO --}}
                        <div class="d-flex align-items-center justify-content-center h-100 bg-light rounded-4">
                            <img src="{{ $defaultImage }}"
                                alt="Aucune photo disponible"
                                class="img-fluid p-4"
                                style="max-height: 80%; object-fit: contain;">
                        </div>
                    @endif
                </div> {{-- Fin .image-area --}}

                {{-- Overlay pour le statut sur l'image --}}
                @if($article->is_sold)
                    <div class="position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill text-white shadow"
                        style="background-color: rgba(var(--bs-primary-rgb), 0.8); z-index: 10;"> {{-- Ajout z-index pour s'assurer que l'overlay est au-dessus --}}
                     @php
    $statusValue = strtolower($article->status->value ?? $article->status);
@endphp

{{-- 1. CAS RÉSERVÉ : On affiche le badge même si is_sold est à 0 --}}
@if($statusValue === 'reserved')
    <span class="badge bg-info ms-auto mb-2 text-dark" style="font-size: 0.8rem;">
        <i class="bi bi-bookmark-check-fill"></i> Article réservé
    </span>

{{-- 2. CAS VENDU : Si is_sold est à 1 ou si le statut est final --}}
@elseif($article->is_sold || in_array($statusValue, ['shipped', 'delivered', 'completed']))
    
    @if($statusValue === 'delivered' || $statusValue === 'completed')
        <span class="badge bg-success ms-auto mb-2" style="font-size: 0.8rem;">
            <i class="bi bi-check-circle-fill"></i> Article vendu & livré
        </span>
    @elseif($statusValue === 'shipped')
        <span class="badge bg-danger ms-auto mb-2" style="font-size: 0.8rem;">
            <i class="bi bi-truck"></i> Article expédié
        </span>
    @else
        <span class="badge bg-warning ms-auto mb-2" style="font-size: 0.8rem;">
            <i class="bi bi-hourglass-split"></i> Vente en cours
        </span>
    @endif

@endif
                    </div>
                @endif

                {{-- Bouton favori sur l'image --}}
                @auth
                    {{-- Formulaire de Favori (Gardé tel quel, juste le z-index est important ici) --}}
                    <form id="favorite-form-show" 
                            action="{{ route('articles.favorite', $article) }}" 
                            method="POST" 
                            class="position-absolute top-0 end-0 m-3" style="z-index: 10;">
                        @csrf
                        <input type="hidden" name="_method" value="{{ auth()->user()->favoriteArticles->contains($article) ? 'DELETE' : 'POST' }}">
                        
                        @if(auth()->user()->favoriteArticles->contains($article))
                            <button type="submit" class="btn btn-lg btn-link text-danger p-0 animate__animated">
                                <i class="bi bi-heart-fill fs-1 heart-shadow" data-action="remove"></i>
                            </button>
                        @else
                            <button type="submit" class="btn btn-lg btn-link text-white p-0 animate__animated">
                                <i class="bi bi-heart fs-1 heart-shadow" data-action="add"></i>
                            </button>
                        @endif
                    </form>
                @endauth
            </div>
        </div> {{-- Fin col-lg-6 (Image) --}}

        {{-- COLONNE 2 : INFORMATIONS (Titre, Prix, Actions) --}}
     <div class="col-lg-6 col-12">
    <div class="card shadow-lg border-0 p-4 rounded-4 h-100"> {{-- h-100 pour prendre la hauteur de la colonne image --}}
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
                    {{-- Utilisation d'une icône de catégorie générique si la catégorie principale est affichée --}}
                    <span class="badge bg-primary fs-6 py-2 px-3 rounded-pill">
                        <i class="bi bi-tag me-1"></i> {{ $article->category->name }}
                    </span>
                </div>

                {{-- Section pour les informations spécifiques aux véhicules --}}
             {{-- Section pour les informations spécifiques aux véhicules --}}
@if ($article->vehicleDetail)
    <div class="mb-4 mt-4 p-3 bg-light rounded-3 border">
        <h4 class="fw-bold mb-3 text-dark"><i class="bi bi-car-front-fill me-2"></i>Caractéristiques du véhicule</h4>
        
        {{-- Utilisation d'une grille 2 colonnes pour les détails --}}
        <div class="row row-cols-2 g-3 small">
            
            {{-- Ligne 1 : Marque/Modèle & Année --}}
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-bookmark me-1"></i>Marque/Modèle:</p>
                <p class="mb-0 fw-bold">{{ $article->vehicleDetail->make->name ?? 'N/A' }} / {{ $article->vehicleDetail->model->name ?? 'N/A' }}</p>
            </div>
            
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-calendar-date me-1"></i> Année :</p>
                <p class="mb-0 fw-bold">{{ $article->vehicleDetail->year }}</p>
            </div>
            
            {{-- Ligne 2 : Kilométrage & Carburant --}}
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-speedometer2 me-1"></i> Kilométrage :</p>
                <p class="mb-0 fw-bold">{{ number_format($article->vehicleDetail->km, 0, ',', ' ') }} km</p>
            </div>
            
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-fuel-pump me-1"></i> Carburant :</p>
                <p class="mb-0 fw-bold">{{ ucfirst($article->vehicleDetail->fuel_type) }}</p>
            </div>
            
            {{-- Ligne 3 : Transmission & Couleur --}}
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-gear-fill me-1"></i> Transmission :</p>
                <p class="mb-0 fw-bold">{{ ucfirst($article->vehicleDetail->transmission) }}</p>
            </div>
            
            <div class="col">
                @if($article->vehicleDetail->color)
                    <p class="mb-0 text-muted"><i class="bi bi-palette me-1"></i> Couleur :</p>
                    <p class="mb-0 fw-bold">{{ $article->vehicleDetail->color }}</p>
                @endif
            </div>

            <hr class="col-12 my-2"> {{-- Séparateur visuel --}}
@if ($article->vehicleDetail->din_power)
            {{-- Ligne 4 : Puissance DIN & Puissance Fiscale --}}
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-lightning-charge me-1"></i> Puissance DIN :</p>
                <p class="mb-0 fw-bold">{{ $article->vehicleDetail->din_power ?? 'N/A' }} ch</p>
            </div>
            @endif
            @if($article->vehicleDetail->fiscal_power)
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-file-text me-1"></i> Puissance Fiscale :</p>
                <p class="mb-0 fw-bold">{{ $article->vehicleDetail->fiscal_power ?? 'N/A' }} CV</p>
            </div>
            @endif
            {{-- Ligne 5 : Portes & Places --}}
            @if ($article->vehicleDetail->number_of_doors)
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-door-open me-1"></i> Nbre de portes :</p>
                <p class="mb-0 fw-bold">{{ $article->vehicleDetail->number_of_doors ?? 'N/A' }}</p>
            </div>
            @endif
            @if( $article->vehicleDetail->number_of_seats)
            <div class="col">
                <p class="mb-0 text-muted"><i class="bi bi-people me-1"></i> Nbre de places :</p>
                <p class="mb-0 fw-bold">{{ $article->vehicleDetail->number_of_seats ?? 'N/A' }}</p>
            </div>
           @endif
            {{-- Ligne 6 : Finition (pleine largeur pour la clarté) --}}
              @if( $article->vehicleDetail->finishing)
            <div class="col-12 mt-2">
                <p class="mb-0 text-muted"><i class="bi bi-gem me-1"></i> Finition :</p>
                <p class="mb-0 fw-bold">{{ $article->vehicleDetail->finishing ?? 'N/A' }}</p>
            </div>
   @endif
  @if ($article->vehicleDetail->euro_standard)
    {{-- Ligne pour la Norme Euro --}}
    <div class="col-12 mt-2">
        <p class="mb-0 text-muted"><i class="bi bi-leaf me-1"></i> Norme Euro :</p>
        <div class="d-flex align-items-center gap-2">
          <p class="mb-0 fw-bold">{{ $article->vehicleDetail->euro_standard->label() }}</p>
            
        </div>
    </div>
@endif
    </div>
@endif
                    </div>

                    {{-- Boutons d'action (Conversation) --}}
                    @php
                        // Variables de conversation PHP (Gardé tel quel)
                        $existingConversation = Auth::check() ? App\Models\Conversation::where('article_id', $article->id)
                            ->where(function($query) use ($article) {
                                $query->where('user_one_id', Auth::id())->where('user_two_id', $article->user_id)
                                    ->orWhere('user_one_id', $article->user_id)->where('user_two_id', Auth::id());
                            })
                            ->first() : null;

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
                                    <button type="button" class="btn btn-primary btn-lg" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#conversationModal" 
                                            data-conversation-id="{{ $existingConversation->id }}" 
                                            data-recipient-id="{{ $recipientId }}" 
                                            data-article-id="{{ $article->id }}">
                                        <i class="bi bi-chat-left-text me-2"></i> Reprendre la conversation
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
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary flex-grow-1 btn-lg">
                                <i class="bi bi-envelope-plus me-2"></i> Connectez-vous pour envoyer un message
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div> {{-- Fin col-lg-6 (Infos) --}}
    </div> {{-- Fin row Image + Infos --}}

    {{-- MODALE DE CONFIRMATION APRÈS L'AJOUT DU FAVORIS (Gardée telle quelle) --}}
    <div class="modal fade" id="favoriteSuccessModal" tabindex="-1" aria-labelledby="favoriteSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoriteSuccessModalLabel">
                        <i class="bi bi-heart-fill me-2"></i> Favori ajouté !
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-5">
                    <h4 class="mb-4">Voulez-vous informer le vendeur de votre intérêt ?</h4>
                    <p class="text-muted">
                        L'envoi d'un message automatique peut accélérer la vente.
                    </p>
                    <div id="favorite-message-error" class="alert alert-danger d-none mt-3"></div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                            Non, merci
                        </button>
                        <button type="button" id="send-auto-message-btn" class="btn btn-primary btn-lg">
                            <span id="send-btn-text">Oui, informer le vendeur</span>
                            <span id="send-btn-spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <hr class="my-5">

{{-- DESCRIPTION + LIVRAISON – VERSION 2025 PARFAITE --}}
<div class="row mt-5">
    <div class="col-12">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header text-white py-4 text-center" 
                 style="background: linear-gradient(135deg, #1e40af, #3b82f6);">
                <h4 class="mb-0 fw-bold">
                    <i class="bi bi-file-text-fill me-3"></i>
                    Description & Livraison
                </h4>
            </div>

            <div class="card-body p-5 bg-light">

                {{-- DESCRIPTION INTELLIGENTE – JAMAIS COUPÉE --}}
                @php
                    $fullText = $article->description;
                    $maxChars = 280; // ≈ 45 mots
                    $shortText = \Illuminate\Support\Str::limit($fullText, $maxChars, '');
                    $needsReadMore = strlen($fullText) > $maxChars;
                @endphp

                <div class="description-box">
                    <p class="text-secondary lh-lg mb-4" style="font-size: 1.1rem;" id="descriptionText">
                        {{ $shortText }}
                        @if($needsReadMore)
                            <span class="text-primary fw-bold">... Lire plus</span>
                        @endif
                    </p>

                    @if($needsReadMore)
                        <div id="fullDescription" style="display: none;">
                            <p class="text-secondary lh-lg">{!! nl2br(e($fullText)) !!}</p>
                        </div>
                    @endif
                </div>

                {{-- BOUTON LIRE PLUS (si besoin) --}}
                @if($needsReadMore)
                    <div class="text-center mt-3">
                        <button id="toggleDescription" class="btn btn-outline-primary rounded-pill px-5">
                            <i class="bi bi-chevron-down me-2"></i>
                            <span class="read-more">Lire plus</span>
                            <span class="read-less" style="display:none;">Lire moins <i class="bi bi-chevron-up ms-2"></i></span>
                        </button>
                    </div>
                @endif

                <hr class="my-5 border-2 opacity-75" style="border-color: #3b82f6;">

                {{-- LIVRAISON – DESIGN LUXE --}}
                <div class="text-center">
                    <h5 class="fw-bold text-primary mb-4">
                        <i class="bi bi-truck fs-3 me-3"></i>
                        Modes de livraison disponibles
                    </h5>

                    <div class="d-flex flex-wrap justify-content-center gap-4">

                        @if($article->type_remise == 'livraison')
                            <div class="p-4 bg-white rounded-4 shadow-sm border border-2 border-primary" style="min-width: 250px;">
                                <img src="{{ asset('images/mondial_relay_logo.png') }}" alt="Mondial Relay" class="mb-3" style="height: 70px;">
                                <h6 class="fw-bold text-primary">Livraison à domicile</h6>
                                <p class="text-muted small">Via Mondial Relay</p>
                            </div>

                            <div class="p-4 bg-white rounded-4 shadow-sm border border-2 border-success" style="min-width: 250px;">
                                       <a href="#" 
           class="d-flex align-items-center gap-3 text-decoration-none text-dark fs-5 fw-bold"
           data-bs-toggle="modal" 
           data-bs-target="#handDeliveryInfoModal"
           onclick="event.preventDefault();">
            <img src="{{ asset('images/poigné.jpg') }}" 
                 alt="Remise en main propre" 
                 class="rounded-circle shadow-sm" 
                 style="width: 80px; height: 80px; object-fit: cover;">
            <span>Remise en main propre</span>
        </a>

        <!-- Badge réduit en petit icône info (ultra discret et classe) -->
        <div class="d-flex align-items-center gap-2 text-success small fw-medium">
            <i class="bi bi-check-circle-fill"></i>
            <span>100% Gratuite</span>
            <i class="bi bi-lightning-charge-fill"></i>
            <span>Ultra rapide</span>
            <i class="bi bi-shield-check"></i>
            <span>Sécurisée</span>
        </div>

        <!-- Optionnel : petit tooltip au survol -->
        <small class="text-muted mt-2 opacity-75">
            <i class="bi bi-info-circle-fill text-primary"></i>
            Validation par code secret ou QR code
        </small>
    </div>

                        @elseif($article->type_remise == 'main_propre')
                            <div class="p-5 bg-white rounded-4 shadow-lg border border-3 border-success">
                                {{-- 1. Logo Main Propre (cliquable) seul --}}
                  <a href="#" 
           class="d-flex align-items-center gap-3 text-decoration-none text-dark fs-5 fw-bold"
           data-bs-toggle="modal" 
           data-bs-target="#handDeliveryInfoModal"
           onclick="event.preventDefault();">
            <img src="{{ asset('images/poigné.jpg') }}" 
                 alt="Remise en main propre" 
                 class="rounded-circle shadow-sm" 
                 style="width: 80px; height: 80px; object-fit: cover;">
            <span>Remise en main propre</span>
        </a>

        <!-- Badge réduit en petit icône info (ultra discret et classe) -->
        <div class="d-flex align-items-center gap-2 text-success small fw-medium">
            <i class="bi bi-check-circle-fill"></i>
            <span>100% Gratuite</span>
            <i class="bi bi-lightning-charge-fill"></i>
            <span>Ultra rapide</span>
            <i class="bi bi-shield-check"></i>
            <span>Sécurisée</span>
        </div>

        <!-- Optionnel : petit tooltip au survol -->
        <small class="text-muted mt-2 opacity-75">
            <i class="bi bi-info-circle-fill text-primary"></i>
            Validation par code secret ou QR code
        </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    {{-- Section Partage (Déplacée dans un conteneur propre) --}}
    <div class="row mt-4">
        <div class="col-12">
            <h4>Partager cette annonce :</h4>
            <div class="d-flex align-items-center flex-wrap gap-2"> {{-- Ajout de flex-wrap et gap pour le mobile --}}
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                    class="btn btn-primary"
                    target="_blank"
                    title="Partager sur Facebook">
                    <i class="bi bi-facebook"></i> Facebook
                </a>
                <a href="https://api.whatsapp.com/send?text={{ urlencode($article->name . ' - ' . url()->current()) }}"
                    class="btn btn-success"
                    target="_blank"
                    title="Partager sur WhatsApp">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->name) }}"
                    class="btn btn-info text-white"
                    target="_blank"
                    title="Partager sur X (Twitter)">
                    <i class="bi bi-twitter"></i> X (Twitter)
                </a>
            </div>
        </div>
    </div>

    <hr class="my-5">

    {{-- Localisation --}}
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

    {{-- Informations sur le vendeur et autres articles (Gardé tel quel) --}}
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-fill me-2"></i>Informations sur le vendeur</h5>
                </div>
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                            <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                                <a href="{{ route('users.select', $article->user->id) }}" class="text-decoration-none d-flex align-items-center">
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
                        </div>
                        
                        @if($article->telephone || $article->email)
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
                                        @if($article->telephone)
                                        <div class="mb-3">
                                            <p class="mb-1 text-muted"><i class="bi bi-telephone me-2"></i>Téléphone :</p>
                                            <a href="tel:{{ $article->telephone }}" class="text-decoration-none fs-5 fw-bold text-dark d-block">
                                                {{ $article->telephone }}
                                            </a>
                                        </div>
                                        @endif
                                        
                                        @if($article->email)
                                        <div>
                                            <p class="mb-1 text-muted"><i class="bi bi-envelope me-2"></i>Email :</p>
                                            <a href="mailto:{{ $article->email }}" class="text-decoration-none fs-5 fw-bold text-dark d-block">
                                                {{ $article->email }}
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-2">Cliquez pour afficher les coordonnées</small>
                            </div>
                        </div>
                        @endif
                    </div> {{-- Fin row align-items-center --}}

                    <hr class="my-4"> {{-- Séparateur --}}

                    {{-- NOUVEAU : Autres articles du vendeur --}}
                    <h5 class="mb-3 fw-bold"><i class="bi bi-collection-fill me-2"></i>Autres annonces de {{ $article->user->name }}</h5>
                 @if(isset($sellerArticles) && $sellerArticles->isNotEmpty())
        <!-- CARROUSEL AUTO QUI DÉFILE SEUL – UNE LIGNE, TOUS LES APPAREILS -->
        <div class="overflow-hidden rounded-4 bg-light p-3">
            <div class="d-flex gap-4 animate-scroll">
                @foreach($sellerArticles as $sellerArticle)
                <div class="d-none d-lg-block">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4"></div>
                    <a href="{{ route('articles.show', $sellerArticle) }}" 
                       class="text-decoration-none flex-shrink-0" 
                       style="width: 280px;">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-lift h-100">
                            <div class="ratio ratio-1x1">
                                <img src="{{ $sellerArticle->main_photo }}"
                                     class="card-img-top object-fit-cover"
                                     alt="{{ $sellerArticle->name }}">
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h6 class="fw-bold text-dark mb-2 text-truncate">
                                    {{ $sellerArticle->name }}
                                </h6>
                                <div class="mt-auto">
                                    <span class="fs-4 fw-bold text-success">
                                        {{ number_format($sellerArticle->price, 2) }} €
                                    </span>
                                </div>
                            </div>
                        </div>

                    </a>
                    </div>
                @endforeach
  

                <!-- DUPLICATION POUR L'EFFET INFINI -->
                @foreach($sellerArticles as $sellerArticle)
                    <a href="{{ route('articles.show', $sellerArticle) }}" 
                       class="text-decoration-none flex-shrink-0" 
                       style="width: 280px;">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-lift h-100">
                            <div class="ratio ratio-1x1">
                                <img src="{{ $sellerArticle->main_photo }}"
                                     class="card-img-top object-fit-cover"
                                     alt="{{ $sellerArticle->name }}">
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h6 class="fw-bold text-dark mb-2 text-truncate">
                                    {{ $sellerArticle->name }}
                                </h6>
                                <div class="mt-auto">
                                    <span class="fs-4 fw-bold text-success">
                                        {{ number_format($sellerArticle->price, 2) }} €
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 mb-3 d-block"></i>
            Aucune autre annonce pour le moment
        </div>
    @endif
</div>
            </div>
        </div>
    </div>

    {{-- Bouton de signalement (Déplacé pour rester logique sous les infos du vendeur) --}}
    <div class="row mt-3">
        <div class="col-12">
            @auth
                @if(Auth::id() !== $article->user_id)
                    <button class="btn btn-outline-danger w-100 btn-lg" data-bs-toggle="modal" data-bs-target="#reportModal">
                        <i class="bi bi-flag-fill me-2"></i> Signaler l'annonce
                    </button>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-danger w-100 btn-lg">
                    <i class="bi bi-flag-fill me-2"></i> Connectez-vous pour signaler
                </a>
            @endauth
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

    {{-- SECTION DE COMPARAISON --}}
    <div class="similar-articles-section mt-5"> {{-- Retiré le container ici car il est déjà dans la structure principale --}}
        <h2 class="text-center mb-4"><i class="bi bi-arrow-down-up me-2"></i>Annonces similaires</h2>
        
        @if(isset($similarArticles) && $similarArticles->isEmpty())
            <div class="alert alert-info text-center" role="alert">
                Aucune autre annonce similaire n'a été trouvée.
            </div>
        @elseif(isset($similarArticles))
            {{-- Desktop : 4 colonnes fixes --}}
            <div class="d-none d-lg-block">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    @foreach ($similarArticles as $similarArticle)
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                                @if($similarArticle->is_featured)
                                    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2" style="z-index: 5;">
                                        <i class="bi bi-star-fill"></i> Mis en avant
                                    </span>
                                @endif

                                <div class="card-img-container" style="height: 200px;">
                                    <img src="{{ $similarArticle->main_photo }}" class="card-img-top h-100 w-100 object-fit-cover" alt="Photo de {{ $similarArticle->name }}">
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold text-truncate">{{ $similarArticle->name }}</h5>
                                    <p class="card-text text-secondary mb-2">{{ Str::limit($similarArticle->description, 50) }}</p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-success py-2 px-3 rounded-pill me-2">
                                                <i class="bi bi-currency-euro me-1"></i> {{ number_format($similarArticle->price, 2) }}
                                            </span>
                                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $similarArticle->city->name ?? 'N/A' }}</small>
                                        </div>
                                        <div class="d-flex align-items-center text-muted mb-2">
                                            <i class="bi bi-tag me-1"></i>
                                            <small>{{ $similarArticle->category->name }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-0 pt-0 pb-3">
                                    <a href="{{ route('articles.show', $similarArticle->id) }}" class="btn btn-primary w-100 rounded-pill">
                                        <i class="bi bi-eye me-2"></i>Voir l'annonce
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Mobile : carrousel horizontal --}}
            <div class="d-lg-none">
                <div class="d-flex overflow-auto gap-3 pb-3">
                    @foreach ($similarArticles as $similarArticle)
                        <div class="flex-shrink-0" style="width: 25%; min-width: 150px;">
                            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                                @if($similarArticle->is_featured)
                                    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2" style="z-index: 5;">
                                        <i class="bi bi-star-fill"></i> Mis en avant
                                    </span>
                                @endif

                                <div class="card-img-container" style="height: 160px;">
                                    <img src="{{ $similarArticle->main_photo }}" class="card-img-top h-100 w-100 object-fit-cover" alt="Photo de {{ $similarArticle->name }}">
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title fw-bold text-truncate">{{ $similarArticle->name }}</h6>
                                    <p class="card-text text-secondary mb-2" style="font-size: 0.8rem;">{{ Str::limit($similarArticle->description, 40) }}</p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-success py-1 px-2 rounded-pill me-2" style="font-size: 0.75rem;">
                                                <i class="bi bi-currency-euro me-1"></i> {{ number_format($similarArticle->price, 2) }}
                                            </span>
                                            <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-geo-alt me-1"></i> {{ $similarArticle->city->name ?? 'N/A' }}</small>
                                        </div>
                                        <div class="d-flex align-items-center text-muted mb-2" style="font-size: 0.7rem;">
                                            <i class="bi bi-tag me-1"></i>
                                            <small>{{ $similarArticle->category->name }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-0 pt-0 pb-2">
                                    <a href="{{ route('articles.show', $similarArticle->id) }}" class="btn btn-primary w-100 btn-sm rounded-pill" style="font-size: 0.8rem;">
                                        <i class="bi bi-eye me-2"></i>Voir l'annonce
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

{{-- MODALS --}}

{{-- Ancien modal pour envoyer un nouveau message (si pas de conversation existante) --}}
@include('articles.partials.message_modal_new')

{{-- Nouveau modal pour afficher la conversation existante (réutilisable) --}}
@include('articles.partials.conversation_modal')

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

{{-- MODAL POUR L'INFO REMISE EN MAIN PROPRE --}}
<div class="modal fade" id="handDeliveryInfoModal" tabindex="-1" aria-labelledby="handDeliveryInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header bg-primary text-white rounded-top-3">
                <h5 class="modal-title" id="handDeliveryInfoModalLabel">
                    <i class="bi bi-hand-index-thumb me-2"></i> Comment fonctionne la remise en main propre ?
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p>Pour un achat sécurisé en personne :</p>
                <ol>
                    <li>Vous convenez d'un lieu de rendez-vous avec le vendeur.</li>
                    <li class="fw-bold">Sur place, vous vérifiez l'état visuel de l'article.</li>
                    <li>Si l'article vous convient, vous finalisez l'achat directement sur le site en sélectionnant "Remise en main propre" lors du paiement.</li>
                </ol>
                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Toutes les transactions doivent être finalisées sur la plateforme pour garantir la sécurité du paiement pour l'acheteur et le vendeur.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Compris !</button>
            </div>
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
    document.getElementById('toggleDescription')?.addEventListener('click', function() {
    const full = document.getElementById('fullDescription');
    const short = document.querySelector('#descriptionText span.text-primary');
    const readMore = this.querySelector('.read-more');
    const readLess = this.querySelector('.read-less');

    if (full.style.display === 'none') {
        full.style.display = 'block';
        short.style.display = 'none';
        readMore.style.display = 'none';
        readLess.style.display = 'inline';
    } else {
        full.style.display = 'none';
        short.style.display = 'inline';
        readMore.style.display = 'inline';
        readLess.style.display = 'none';
    }
});
  document.addEventListener("DOMContentLoaded", function () {
    
    // --- 🌍 Logique d'initialisation de la Carte Leaflet (si les coordonnées existent) ---
    @if($article->city && $article->city->latitude && $article->city->longitude)
        var mapContainer = document.getElementById('map');
        
        // Vérifie si l'élément 'map' existe avant d'essayer d'initialiser la carte
        if (mapContainer) {
            var latitude = {{ $article->city->latitude }};
            var longitude = {{ $article->city->longitude }};
            var map = L.map('map').setView([latitude, longitude], 13);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            var marker = L.marker([latitude, longitude])
                .addTo(map)
                .bindPopup("<b>{{ $article->city->name }}</b><br>{{ $article->city->postal_code }}");

            marker.openPopup(); 

            // Correction de l'invalidation de la taille de la carte si elle est dans un modal
            // La vérification $('#imageModal') suppose l'utilisation de jQuery pour Bootstrap Modals.
            // On peut aussi utiliser l'API vanilla JS/Bootstrap 5, mais on garde jQuery pour la compatibilité avec votre code.
            $('#imageModal').on('shown.bs.modal', function() {
                map.invalidateSize();
            });
        }
    @endif

    // --- 📜 Logique "Lire plus/moins" ---
    const shortDescription = document.getElementById('shortDescription');
    const fullDescription = document.getElementById('fullDescription');
    const readMoreBtn = document.getElementById('readMoreBtn');

    // N'exécute la logique que si tous les éléments nécessaires existent (la description est longue)
    if (readMoreBtn && shortDescription && fullDescription) {
        readMoreBtn.addEventListener('click', function() {
            // Utilise 'data-expanded' pour déterminer l'état actuel
            const expanded = readMoreBtn.getAttribute('data-expanded') === 'true';

            if (expanded) {
                // Rétracter
                fullDescription.style.display = 'none';
                shortDescription.style.display = 'block';
                readMoreBtn.textContent = 'Lire plus';
                readMoreBtn.setAttribute('data-expanded', 'false');
            } else {
                // Déployer
                fullDescription.style.display = 'block';
                shortDescription.style.display = 'none';
                readMoreBtn.textContent = 'Lire moins';
                readMoreBtn.setAttribute('data-expanded', 'true');
            }
        });
    }
});

    function showImageInModal(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const favoriteForm = document.getElementById('favorite-form-show');
        if (!favoriteForm) return; // Sécurité

        const heartIcon = favoriteForm.querySelector('i');
        const methodInput = favoriteForm.querySelector('[name="_method"]');
        const favoriteSuccessModal = new bootstrap.Modal(document.getElementById('favoriteSuccessModal'));
        const sendAutoMessageBtn = document.getElementById('send-auto-message-btn');
        
        // Variables de contexte Blade
        const vendorId = {{ $article->user_id }};
        const articleId = {{ $article->id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        const messageErrorAlert = document.getElementById('favorite-message-error');
        const sendBtnText = document.getElementById('send-btn-text');
        const sendBtnSpinner = document.getElementById('send-btn-spinner');

        function showToast(message, type = 'success') {
            console.log(`[Notification ${type.toUpperCase()}]: ${message}`);
            // TODO: Intégrer votre propre système de Toast ici (ex: Toast Bootstrap)
        }

        // Met à jour l'icône de cœur ET les attributs du formulaire
        function updateHeart(action) {
            if (!heartIcon) return;
            
            if (action === 'added') {
                // Changement de l'icône et de la couleur
                heartIcon.classList.remove('bi-heart', 'text-white');
                heartIcon.classList.add('bi-heart-fill', 'text-danger');
                heartIcon.setAttribute('data-action', 'remove');
                // Changement de la méthode dans le champ caché pour la prochaine action (suppression)
                methodInput.value = 'DELETE';
                // Changement de la route vers unfavorite pour la prochaine action
                favoriteForm.action = '{{ route('articles.unfavorite', $article) }}';

            } else if (action === 'removed') {
                // Changement de l'icône et de la couleur
                heartIcon.classList.remove('bi-heart-fill', 'text-danger');
                heartIcon.classList.add('bi-heart', 'text-white');
                heartIcon.setAttribute('data-action', 'add');
                // Changement de la méthode dans le champ caché pour la prochaine action (ajout)
                methodInput.value = 'POST';
                // Changement de la route vers favorite pour la prochaine action
                favoriteForm.action = '{{ route('articles.favorite', $article) }}';
            }
        }

        // --- 1. Interception et Ajout/Suppression du Favori ---
        favoriteForm.addEventListener('submit', function(e) {
            e.preventDefault(); // TRÈS IMPORTANT : Empêche la soumission normale du formulaire
            
            const action = heartIcon.getAttribute('data-action');
            const url = this.action;
            const formMethod = methodInput.value; // Récupère 'POST' ou 'DELETE'

            // L'objet FormData permet de capturer automatiquement tous les champs du formulaire,
            // y compris _token et _method, sans avoir à les construire manuellement.
            const formData = new FormData(this); 
            
            // Si la méthode est DELETE, nous devons nous assurer que Laravel la gère via POST avec _method.
            const httpMethod = 'POST'; 
            
            // Si vous préférez URLSearchParams (comme dans la version précédente):
            const payload = {
                _token: csrfToken,
                _method: formMethod,
            };

            // Utilisation de fetch
            fetch(url, {
                method: httpMethod, 
                headers: {
                    // Important : Ne pas définir Content-Type si on utilise FormData ou URLSearchParams, 
                    // mais ici on utilise x-www-form-urlencoded pour la compatibilité avec Laravel POST/_method
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest' // Pour que Laravel renvoie JSON
                },
                body: new URLSearchParams(payload)
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(({ status, body }) => {
                if (status >= 200 && status < 300) { // Vérifie tous les succès (y compris 200 OK)
                    showToast(body.message, 'success');
                    updateHeart(body.action);

                    if (body.action === 'added') {
                        favoriteSuccessModal.show();
                    } else if (body.action === 'removed') {
                        favoriteSuccessModal.hide();
                    }
                } else {
                    showToast(body.error || 'Une erreur est survenue.', 'error');
                }
            })
            .catch(error => {
                showToast('Erreur de connexion : ' + error.message, 'error');
            });
        });

        // --- 2. Envoi du Message Automatique (Inchangé) ---
        sendAutoMessageBtn.addEventListener('click', function() {
            // Logique de chargement
            sendBtnText.classList.add('d-none');
            sendBtnSpinner.classList.remove('d-none');
            messageErrorAlert.classList.add('d-none');
            messageErrorAlert.textContent = '';

            const payload = {
                recipient_id: vendorId,
                article_id: articleId,
                is_automatic_favorite: 1, 
                _token: csrfToken,
            };

            fetch('{{ route('messages.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(payload)
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(({ status, body }) => {
                if (status === 201) { 
                    showToast('Message envoyé au vendeur !', 'success');
                    favoriteSuccessModal.hide();
                } else {
                    messageErrorAlert.textContent = body.error || 'Erreur lors de l\'envoi du message.';
                    messageErrorAlert.classList.remove('d-none');
                }
            })
            .catch(error => {
                messageErrorAlert.textContent = 'Erreur réseau lors de l\'envoi : ' + error.message;
                messageErrorAlert.classList.remove('d-none');
            })
            .finally(() => {
                sendBtnText.classList.remove('d-none');
                sendBtnSpinner.classList.add('d-none');
            });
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
    .animate-scroll {
        display: flex;
        width: max-content;
        animation: scroll 30s linear infinite;
    }

    @keyframes scroll {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }

    .card-img-top {
        transition: transform 0.4s ease;
    }
    .card:hover .card-img-top {
        transform: scale(1.08);
    }
</style>
@endpush