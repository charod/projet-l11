@extends('layouts.app2')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@php
use App\Enums\OrderStatus;
use App\Enums\ArticleStatus;
@endphp

<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url()->previous() }}" class="btn btn-link me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="d-flex align-items-center flex-grow-1 justify-content-center">
            {{-- Photo de l'article en guise d'avatar --}}
            <a href="{{ route('articles.show', $article->id) }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ $article->photos->first()->url ?? asset('images/default.png') }}"
                     class="rounded-circle me-2" alt="Photo de l'article" width="40" height="40">
                <div>
                    <h5 class="mb-0 text-dark">{{ $interlocutor->name }}</h5>
                    {{-- STATUT EN LIGNE / DERNIÈRE ACTIVITÉ --}}
                    <small class="text-muted">
                        @if($interlocutor->is_online)
                            <span class="text-success"><i class="bi bi-circle-fill" style="font-size: 0.7em;"></i> En ligne</span>
                        @else
                            @if($interlocutor->last_seen)
                                Il y a {{ $interlocutor->last_seen->diffForHumans(null, true) }}
                            @else
                                Jamais vu
                            @endif
                        @endif
                    </small>
                    {{-- FIN STATUT --}}
                </div>
            </a>
        </div>
        {{-- Bouton Signaler --}}
        <button class="btn btn-danger btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#reportUserModal">
            <i class="bi bi-flag-fill me-1"></i> Signaler
        </button>
    </div>

    {{--- Messages section ---}}
    <div class="chat-box p-3 rounded mb-4" style="max-height: 60vh; overflow-y: auto;">
        @foreach($messages as $msg)
            @if($msg->sender_id === auth()->id())
                {{-- Message sent by current user --}}
                <div class="d-flex justify-content-end mb-3"> {{-- justify-content-end for right alignment --}}
                    <div class="bg-primary text-white p-2 rounded chat-message chat-sent">
                        {{ $msg->content }}
                        <div class="small text-end mt-1 text-white-50"> {{-- text-end for time/read status --}}
                            <span class="me-1">{{ $msg->created_at->format('H:i') }}</span>
                            @if($msg->read)
                                <i class="bi bi-check2-all text-info"></i> {{-- Double check for read --}}
                            @else
                                <i class="bi bi-check2 text-white-50"></i> {{-- Single check for sent/not read --}}
                            @endif
                        </div>
                        @if($msg->attachment_url)
                            <div class="mt-2">
                                <img src="{{ $msg->attachment_url }}"
                                     alt="Pièce jointe"
                                     class="img-fluid rounded"
                                     style="max-width: 200px;">
                            </div>
                        @endif
                    </div>
                </div>
            @else
                {{-- Message received from interlocutor --}}
                <div class="d-flex justify-content-start mb-3"> {{-- justify-content-start for left alignment --}}
                    <div class="bg-light p-2 rounded chat-message chat-received">
                        {{ $msg->content }}
                        <div class="small text-start mt-1 text-muted"> {{-- text-start for time/read status --}}
                            <span class="me-1">{{ $msg->created_at->format('H:i') }}</span>
                            @if($msg->read)
                                <i class="bi bi-check2-all text-info"></i>
                            @else
                                <i class="bi bi-check2 text-muted"></i>
                            @endif
                        </div>
                        @if($msg->attachment_path)
                            @php
                                $ext = pathinfo($msg->attachment_path, PATHINFO_EXTENSION);
                                $filename = basename($msg->attachment_path);
                            @endphp

                            @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                <div class="mt-2">
                                    <img src="{{ Storage::url($msg->attachment_path) }}" class="img-fluid rounded" style="max-width:200px;">
                                </div>
                            @else
                                <div class="mt-2">
                                    <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank" class="ms-2 text-decoration-none">
                                        <i class="bi bi-paperclip"></i> {{ $filename }} ({{ strtoupper($ext) }})
                                    </a>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>
    {{--- End Messages section ---}}

<div id="typingIndicator" class="small text-muted mb-2 d-none">
        </div>

    <form id="chatForm" action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="recipient_id" value="{{ $interlocutor->id }}">
        <input type="hidden" name="article_id" value="{{ $article->id }}">

        <div class="input-group">
            <textarea name="content" id="messageContent" class="form-control" rows="1" placeholder="Votre message…" required></textarea>

            <label class="btn btn-outline-secondary mb-0">
                <i class="bi bi-paperclip"></i>
                <input type="file" name="attachment" id="attachmentInput" class="d-none"
                        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
            </label>

            <button class="btn btn-primary" type="submit">
                <i class="bi bi-send"></i>
            </button>
        </div>

        <div id="filePreview" class="mt-2 small text-muted d-none">
            <i class="bi bi-file-earmark"></i> <span id="fileName"></span>
            <button type="button" class="btn btn-sm btn-link text-danger" id="removeFile">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </form>



<div class="d-flex flex-column flex-md-row gap-3 mb-4">
    @auth
        @php
            $isSeller       = Auth::id() === $article->user_id;
            $order          = $article->order;
            $shipping       = $order?->shipping ?? null;
            $articleStatus  = $article->status->value;
            $hasOrder       = $order !== null;

            // Vendeur ou acheteur ?
            $isBuyer        = $hasOrder && Auth::id() === $order->user_id;

            // Mode de livraison
            $deliveryMode = $shipping?->provider
                         ?? $order?->delivery_method
                         ?? $article->delivery_method
                         ?? 'unknown';
            $isMainPropre = $deliveryMode === 'main_propre';

            // Statut paiement étendu (inclut pending_scheduling)
            $orderIsPaid = $hasOrder && in_array($order->status, [
                'paid',
                'pending_scheduling',
                'scheduled',
                'shipped',
                'delivered'
            ]);

            // Offre de l'utilisateur connecté
            $userOffer = Auth::user()->offers()
                ->where('article_id', $article->id)
                ->latest()
                ->first();
        @endphp
{{-- ====================== VENDEUR ====================== --}}
@if($isSeller)

    @if($articleStatus === 'delivered')
          
            <div class="card-header bg-success text-white text-center py-5"></div>
            <i class="bi bi-trophy fs-1 text-warning"></i>
            <h4>Transaction terminée avec succès !</h4>
            <p class="fw-bold text-success">L'article a été remis en main propre</p>
        </div>

        {{-- BLOC AVIS VENDEUR --}}
        @php

            $buyer = $order->user;
            $hasLeftReview = \App\Models\Avis::where('author_id', Auth::id())
                ->where('article_id', $article->id)
                ->exists();
                 $transactionId = $shipping->order->transaction->id ?? null;
        @endphp

        @if(!$hasLeftReview)
            <div class="text-center mt-4 pt-3 border-top">
                <p class="fw-bold mb-3">
                    Aidez la communauté : laissez un avis sur votre expérience avec {{ $buyer->name }}
                </p>
                <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#reviewModal">
                    Laisser un avis
                </button>
            </div>
            @include('partials.review_modal')
        @else
            <div class="text-center mt-4">
                <span class="badge bg-success p-3 fs-6">
                    Votre avis a été enregistré !
                </span>
            </div>
        @endif

    @elseif($hasOrder && $shipping)
   @php $latestAppointment = $shipping->handoverAppointments()->latest('appointment_at')->first(); @endphp
        @if($isMainPropre)
            @include('partials.seller_handover_actions', compact('shipping', 'latestAppointment', 'order', 'article'))
        @else
            @include('partials.seller_shipping_actions', compact('shipping'))
        @endif

    @elseif($hasOrder && $article->status->value === 'sold')
        <div class="text-center p-5 bg-light rounded shadow">
            <i class="bi bi-gift fs-1 text-success mb-3"></i>
            <h4 class="text-success">Paiement reçu !</h4>
            <p class="mb-4">
                L’acheteur a payé <strong>{{ number_format($order->total_amount/100, 2, ',', ' ') }} €</strong><br>
                Confirmez la disponibilité pour lancer la remise.
            </p>
            <a href="{{ route('articles.confirm_availability', $article) }}" class="btn btn-success btn-lg px-5">
                Confirmer la disponibilité
            </a>
        </div>

    @else
        {{-- 1. OFFRES ACCEPTÉES EN ATTENTE DE PAIEMENT (priorité max) --}}
        @include('partials.seller_accepted_offer_pending_payment')

   {{-- 2. OFFRES EN ATTENTE DE RÉPONSE --}}
@php
    $pendingOffers = $article->offers()
        ->where('is_accepted', false)
        ->where('is_rejected', false)
        ->whereNotNull('expired_at') // On s'assure qu'il y a un délai
        ->with('user')
        ->latest()
        ->get();
@endphp

@if($pendingOffers->isNotEmpty())
    <div class="border rounded-4 p-4 bg-light mt-4 shadow-sm">
        <h6 class="text-primary mb-4 fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-hourglass-split"></i>
            Offres en attente de réponse ({{ $pendingOffers->count() }})
        </h6>
        <div class="row g-3">
            @foreach($pendingOffers as $offer)
                @php
                $now = now();
                $expiration = $offer->expired_at;
                $isExpired = $now->greaterThan($expiration);
            $totalHours = (int) $now->diffInHours($expiration);
                $minutes = $now->diffInMinutes($expiration) % 60;
                    $isExpired = now()->greaterThan($offer->expired_at);
                    $remaining = now()->diffForHumans($offer->expired_at, \Carbon\CarbonInterface::DIFF_ABSOLUTE);
                @endphp
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between p-3 bg-white rounded-4 shadow-sm border-start border-primary border-4">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $offer->user->avatar ?? asset('images/avatar.png') }}"
                                 class="rounded-circle object-fit-cover" 
                                 style="width:55px;height:55px;" 
                                 alt="{{ $offer->user->name }}">
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <strong class="text-dark">{{ $offer->user->name }}</strong>
                                    {{-- BADGE DE DÉLAI --}}
                                    <span class="badge {{ $isExpired ? 'bg-danger' : 'bg-info-subtle text-info' }} rounded-pill fw-normal">
                                        <i class="bi bi-clock me-1"></i>
                                        @if($isExpired)
                                            Expirée
                                  @else
                Expire dans {{ $totalHours }}h {{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}min
            @endif
                                    </span>
                                </div>
                                <small class="text-muted">Reçue {{ $offer->created_at->diffForHumans() }}</small>
                                @if($offer->message)
                                    <p class="small text-muted mt-1 mb-0 fst-italic">« {{ Str::limit($offer->message, 80) }} »</p>
                                @endif
                            </div>
                        </div>

                        <div class="text-end">
                            <div class="fs-4 fw-bold text-success mb-2">
                                {{ number_format($offer->amount, 0, ',', ' ') }} €
                            </div>
                            
                            @if(!$isExpired)
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-success btn-sm px-4 rounded-3"
                                            data-bs-toggle="modal" data-bs-target="#acceptOfferModal"
                                            data-offer-id="{{ $offer->id }}"
                                            data-buyer-name="{{ $offer->user->name }}"
                                            data-amount="{{ number_format($offer->amount, 0, ',', ' ') }}">
                                        Accepter
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm px-4 rounded-3"
                                            data-bs-toggle="modal" data-bs-target="#rejectOfferModal"
                                            data-offer-id="{{ $offer->id }}"
                                            data-buyer-name="{{ $offer->user->name }}">
                                        Refuser
                                    </button>
                                </div>
                            @else
                                <span class="text-danger small fw-bold">Délai dépassé</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    {{-- Votre condition elseif existante pour le vide --}}
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1"></i>
        <p class="mt-3">Aucune offre active pour le moment</p>
    </div>
@endif
    @endif



{{-- ====================== ACHETEUR ====================== --}}
@else

@php
    $paidTransaction = $article->transactions()
        ->where('buyer_id', Auth::id())
        ->where('status', 'paid')
        ->first();

    $shipping = null;
    $latestHandover = null;
    $isDelivered = false;
 
    if ($paidTransaction && $paidTransaction->shipping_method === 'main_propre') {
        
        $order = \App\Models\Order::where('transaction_id', $paidTransaction->id)->first();

        if ($order) {
            $shipping = \App\Models\Shipping::where('order_id', $order->id)->first();

            if ($shipping) {
                // ON GÈRE TOUS LES CAS : proposition, accepté, ET LIVRÉ
                if ($shipping->status === 'delivered') {
                    $isDelivered = true;
                } elseif (in_array($shipping->status, ['scheduled_proposed', 'scheduled'])) {
                    $latestHandover = $shipping->handoverAppointments()
                        ->whereIn('status', ['proposed', 'accepted'])
                        ->latest('appointment_at')
                        ->first();
                }
            }
        }
    }
@endphp

    {{-- PAIEMENT + MAIN PROPRE --}}
 @if($paidTransaction && $paidTransaction->shipping_method === 'main_propre')

   @if($isDelivered)
    <div class="container my-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-success text-white text-center py-5">
                <i class="bi bi-trophy fs-1 text-warning mb-3"></i>
                <h2>Transaction terminée !</h2>
            </div>
            <div class="card-body text-center py-5 bg-light">
                <i class="bi bi-check-circle-fill fs-1 text-success mb-4"></i>
                <h4>L'article a été remis en main propre</h4>
                <p class="lead text-success fw-bold mb-4">
                    Merci pour votre confiance
                </p>

                {{-- BLOC AVIS ACHETEUR --}}
                @php
                    $seller = $article->user;
                    $hasLeftReview = \App\Models\Avis::where('author_id', Auth::id())
                        ->where('article_id', $article->id)
                        ->exists();
                        $transactionId = $shipping->order->transaction->id ?? null;
                @endphp

                @if(!$hasLeftReview)
                {{-- DEBUG TEMPORAIRE – SUPPRIME APRÈS --}}

                    <div class="mt-4 pt-3 border-top">
                        <p class="fw-bold mb-3">
                            Aidez la communauté : laissez un avis sur votre expérience avec {{ $seller->name }}
                        </p>
                        <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#reviewModal">
                            Laisser un avis
                        </button>
                    </div>
                    @include('partials.review_modal')
                @else
                    <div class="mt-4">
                        <span class="badge bg-success p-3 fs-6">
                            Votre avis a été enregistré !
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>


    @elseif($latestHandover)
        {{-- RDV EN COURS (proposé ou accepté) --}}
        @include('partials.handover_actions', [
            'shipping'          => $shipping,
            'latestAppointment' => $latestHandover,
            'article'           => $article,
            'order'             => $order
            
        ])

    @else
        {{-- AUCUN RDV ENCORE --}}
        <div class="container my-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white text-center py-5">
                    <h2>Paiement confirmé !</h2>
                </div>
                <div class="card-body text-center py-5 bg-light">
                    <h4>Remise en main propre</h4>
                    <p class="lead text-muted mb-4">
                        Le vendeur doit proposer un rendez-vous très bientôt.
                    </p>
                    <span class="badge bg-warning text-dark fs-6 px-4 py-2 animate__animated animate__pulse animate__infinite">
                        En attente de proposition du vendeur
                    </span>
                </div>
            </div>
        </div>
    @endif
    @elseif($paidTransaction && $paidTransaction->shipping_method !== 'main_propre')
        {{-- Colis déjà géré plus haut --}}
        @if($article->status->value === 'delivered')
            <div class="alert alert-success text-center p-5 rounded-3 shadow">Colis reçu ! Merci pour votre achat</div>
        @elseif($article->status->value === 'shipped')
            <div class="alert alert-info text-center p-5 border-primary">Colis expédié — Suivre mon colis</div>
        @else
            <div class="alert alert-info text-center p-5 border rounded-3">Paiement confirmé — En attente d’expédition</div>
        @endif

    @elseif($userOffer?->is_accepted && ! $userOffer->isPaid())
        @include('partials.buyer_offer_accepted_unpaid', compact('userOffer', 'article'))

   @elseif($userOffer && ! $userOffer->is_accepted && ! $userOffer->is_rejected)
    @php
        $now = now();
        $expiration = $userOffer->expired_at;
        $isExpired = $expiration ? $now->greaterThan($expiration) : false;

        if ($expiration && !$isExpired) {
            $diff = $now->diff($expiration);
            // Format : "23h 45min" ou "1j 02h" si plus de 24h
            $remaining = $diff->d > 0 
                ? $diff->format('%dj %hh %imin') 
                : $diff->format('%hh %imin');
        }
    @endphp

<div class="card border-primary border-opacity-25 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column align-items-center text-center">
                <div class="mb-4">
                     <div class="mb-3">
                <i class="bi bi-send-check fs-1 text-primary animate__animated animate__pulse animate__infinite d-inline-block"></i>
            </div>
                </div>
                
                <h3 class="fw-bold text-dark mb-2">Offre envoyée !</h3>
                <p class="text-muted fs-5 mb-4">
                    Vous avez proposé 
                    <span class="text-success fw-bold">{{ number_format($userOffer->amount, 0, ',', ' ') }} €</span> au vendeur.
                </p>

                @if($expiration)
                    <div class="p-2 px-4 bg-light rounded-pill border shadow-sm mb-3">
                        @if($isExpired)
                            <span class="text-danger fw-bold">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> Offre expirée
                            </span>
                        @else
                            <span class="text-primary fw-medium">
                                <i class="bi bi-clock-history me-1"></i> 
                                Expire dans : <strong>{{ $remaining }}</strong>
                            </span>
                        @endif
                    </div>
                    
                    <p class="small text-muted mb-4">
                        Le vendeur doit répondre avant le <strong>{{ $expiration->format('d/m à H:i') }}</strong>.
                    </p>
                @endif

             <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-4" 
        data-bs-toggle="modal" data-bs-target="#cancelOfferModal">
    <i class="bi bi-x-circle me-1"></i> Annuler mon offre
</button>
            </div>
        </div>
    </div>
    @else
        <div class="d-flex flex-column gap-3">
            <a href="{{ route('payment.direct', $article) }}" class="btn btn-primary btn-lg">
                Acheter maintenant ({{ number_format($article->price, 2, ',', ' ') }} €)
            </a>
            <button class="btn btn-outline-success btn-lg" data-bs-toggle="modal" data-bs-target="#offerModal">
                Faire une offre
            </button>
        </div>
    @endif

@endif
@endauth 
</div>
{{-- MODALE : ANNULER L'OFFRE --}}
@if(isset($userOffer) && $userOffer)
<div class="modal fade" id="cancelOfferModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h4 class="fw-bold">Annuler votre offre ?</h4>
                <p class="text-muted">
                    Vous êtes sur le point de retirer votre offre de 
                    <strong class="text-dark">{{ number_format($userOffer->amount, 0, ',', ' ') }} €</strong>.<br>
                    Cette action est irréversible.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Garder l'offre</button>
                
                <form action="{{ route('offers.canceled', $userOffer->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        Oui, annuler l'offre
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
{{-- MODALE : ACCEPTER L'OFFRE --}}
<div class="modal fade" id="acceptOfferModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="acceptForm">
            @csrf
            @method('PATCH')
            <input type="hidden" name="offer_id" id="accept_offer_id">

            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        Accepter l'offre de <span id="accept_buyer_name"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-5">
                    <i class="bi bi-check-circle-fill text-success fs-1 mb- mb-3"></i>
                    <h4>Confirmer l'acceptation ?</h4>
                    <p class="fs-3 fw-bold text-success" id="accept_amount_display"></p>
                    <p class="text-muted">
                        L’acheteur sera notifié immédiatement et pourra payer.<br>
                        <strong>Toutes les autres offres seront refusées automatiquement.</strong>
                    </p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        Oui, accepter cette offre
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODALE : REFUSER L'OFFRE --}}
<div class="modal fade" id="rejectOfferModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="rejectForm">
            @csrf
            @method('PATCH')
            <input type="hidden" name="offer_id" id="reject_offer_id">

            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        Refuser l'offre de <span id="reject_buyer_name"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-center mb-4">
                        Voulez-vous vraiment refuser cette offre ?
                    </p>
                    <div class="mb-3">
                        <label class="form-label">Message de refus (facultatif)</label>
                        <textarea name="reject_message" class="form-control" rows="3"
                                  placeholder="Ex: Merci, mais le prix est trop bas..."></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger btn-lg px-5">
                        Refuser l'offre
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="returnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="#">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Demande de retour</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Motif du retour</label>
                        <select name="reason" class="form-select" required>
                            <option value="">Sélectionnez un motif</option>
                            <option value="wrong_item">Article non conforme</option>
                            <option value="damaged">Article endommagé</option>
                            <option value="other">Autre raison</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Commentaires</label>
                        <textarea name="comments" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Envoyer la demande</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Modal pour faire une offre --}}

    <div class="modal fade" id="offerModal" tabindex="-1" aria-labelledby="offerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('offers.store') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="offerModalLabel">Faire une offre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="offer_amount" class="form-label">Votre offre (€)</label>
                        <input type="number" class="form-control" id="offer_amount" name="amount"
                                min="0" step="0.01" required placeholder="Ex. 25.00">
                    </div>
                    <div class="mb-3">
                        <label for="offer_message" class="form-label">Message (optionnel)</label>
                        <textarea class="form-control" id="offer_message" name="message" rows="3"
                                        placeholder="Proposez un échange ou commentez votre offre..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Envoyer l’offre</button>
                </div>
            </form>
        </div>
    </div>
<div class="modal fade" id="makeOfferModal" tabindex="-1" aria-labelledby="makeOfferModalLabel">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('offers.store') }}" id="makeOfferForm" novalidate>
            @csrf
            <input type="hidden" name="article_id" value="{{ $article->id }}">

            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="makeOfferModalLabel">
                        Faire une offre pour <strong>{{ $article->name }}</strong>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <!-- ALERTE ERREUR (s'affiche si retour Laravel) -->
                    @if($errors->has('amount'))
                        <div class="alert alert-danger text-center fw-bold">
                            {{ $errors->first('amount') }}
                        </div>
                    @endif

                    <div class="text-center mb-4">
                        <div class="fs-3 fw-bold text-primary">
                            Prix : {{ number_format($article->price, 2) }} €
                        </div>
                        <small class="text-muted d-block">
                            Offre entre 
                            <strong class="text-danger">{{ number_format($article->price * 0.30, 2) }} €</strong>
                            et 
                            <strong class="text-success">{{ number_format($article->price, 2) }} €</strong>
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="offer_amount" class="form-label fw-bold fs-5">Votre offre</label>
                        <div class="input-group input-group-lg">
                            <input
                                type="number"
                                step="0.01"
                                name="amount"
                                id="offer_amount"
                                class="form-control text-center fs-3 fw-bold @error('amount') is-invalid @enderror"
                                value="{{ old('amount') }}"
                                min="{{ $article->price * 0.30 }}"
                                max="{{ $article->price }}"
                                required
                                placeholder="{{ number_format($article->price * 0.8, 2) }}"
                            >
                            <span class="input-group-text fs-3">€</span>
                            @error('amount')
                                <div class="invalid-feedback d-block text-center fw-bold">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <textarea name="message" rows="3" class="form-control" 
                                  placeholder="Message au vendeur (facultatif)">{{ old('message') }}</textarea>
                    </div>
                </div>

                <div class="modal-footer justify-content-center gap-3">
                    <button type="button" class="btn btn-secondary btn-lg px-4" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        Envoyer l'offre
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Réouverture automatique si erreur Laravel -->
@if($errors->has('amount'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('makeOfferModal')).show();
    });
</script>
@endif
    {{-- NOUVELLE MODALE : Confirmer le paiement --}}
    <div class="modal fade" id="confirmPaymentModal" tabindex="-1" aria-labelledby="confirmPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="confirmPaymentForm" method="POST" class="modal-content">
                @csrf
                @method('PUT') {{-- Ou PATCH, selon ton choix pour la mise à jour --}}
                <input type="hidden" name="offer_id_to_confirm" id="offerIdToConfirm">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmPaymentModalLabel">Confirmer le paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr que l'acheteur a effectué le paiement pour cette offre ?</p>
                    <p class="text-muted small">Cette action marquera l'offre comme "Payée".</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Confirmer le paiement</button>
                </div>
            </form>
        </div>
    </div>
    
{{-- Modal pour Signaler un utilisateur --}}
<div class="modal fade" id="reportUserModal" tabindex="-1" aria-labelledby="reportUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        {{-- IMPORTANT : Supprimez method="POST" et action="{{ route('reports.store') }}" d'ici --}}

        <form id="reportForm" class="modal-content">
            @csrf
            <input type="hidden" name="reported_user_id" value="{{ $interlocutor->id }}">
            <input type="hidden" name="article_id" value="{{ $article->id }}">
            <div class="modal-header">
                <h5 class="modal-title" id="reportUserModalLabel">Signaler cet utilisateur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="report_reason" class="form-label">Raison du signalement</label>
                    <select class="form-select" id="report_reason" name="reason" required>
                        <option value="">Sélectionnez une raison</option>
                        <option value="spam">Spam / Publicité indésirable</option>
                        <option value="harassment">Harcèlement ou propos inappropriés</option>
                        <option value="scam">Tentative d'arnaque</option>
                        <option value="fake_account">Compte frauduleux / Faux profil</option>
                        <option value="other">Autre (précisez dans le message)</option>
                    </select>
                </div>
               <div class="mb-3">
                    <label for="reportDescription" class="form-label fw-bold">Détails (facultatif)</label>
                    <textarea class="form-control" id="reportDescription" name="description" rows="4"
                                placeholder="Décrivez plus en détail la raison du signalement..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger" id="submitReportBtn">Envoyer le signalement</button>
            </div>
        </form>
    </div>
</div>

</div> 
@endsection

@push('styles')
<style>
    /* Votre CSS existant */
    
    .chat-message {
        max-width: 70%;
        word-wrap: break-word;
        padding: 0.75rem 1rem;
        border-radius: 1rem;
        position: relative;
        animation: fadeIn 0.3s ease;
    }
    .chat-sent {
        background-color: #0d6efd; /* Keep blue for sent messages, but you could change this to a darker gray if preferred */
        color: white;
        /* Removed align-self and margin-left: auto; as d-flex justify-content-end on parent handles it */
    }
    .chat-received {
        background-color: #e0e0e0; /* Light gray for received messages */
        color: #333;
        /* Removed align-self and margin-right: auto; as d-flex justify-content-start on parent handles it */
    }
    .chat-meta {
        font-size: 0.75rem;
        color: #999;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    .chat-bubble {
        display: flex;
        flex-direction: column;
        margin-bottom: 1rem;
    }
    .chat-container {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    #filePreview {
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 5px 10px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    #removeFile {
        padding: 0;
        line-height: 1;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .chat-box::-webkit-scrollbar { width: 6px; }
    .chat-box::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 3px; }

    /* NOUVEAU CSS ET MODIFICATIONS */
    .chat-box {
        background-color: #f0f0f0 !important; /* Gris clair pour la zone de chat (était vert très clair) */
        border: 1px solid #dcdcdc; /* Bordure plus douce pour le gris */
        display: flex; /* Make the chatbox a flex container */
        flex-direction: column; /* Stack messages vertically */
        align-items: center; /* Center content horizontally within the scrollable area */
        padding: 15px; /* Add some padding inside the chatbox */
    }

    /* Override Bootstrap's justify-content-between on d-flex align-items-center mb-4 */
    .d-flex.align-items-center.mb-4 > .flex-grow-1 {
        display: flex;
        justify-content: center; /* Centrer le titre et l'image */
        align-items: center;
        text-align: center; /* Assure que le texte lui-même est centré si nécessaire */
    }

    /* Styles pour décaler les messages à gauche et à droite tout en les centrant */
    /* Sent messages (right-aligned) */
    .d-flex.justify-content-end {
        width: 100%; /* Ensure the flex container takes full width */
        max-width: 800px; /* Limit the overall width of the chat "line" for centering effect */
        margin-left: auto; /* Push to center-right */
        margin-right: auto; /* Push to center-left */
    }

    /* Received messages (left-aligned) */
    .d-flex.justify-content-start {
        width: 100%; /* Ensure the flex container takes full width */
        max-width: 800px; /* Limit the overall width of the chat "line" for centering effect */
        margin-left: auto; /* Push to center-right */
        margin-right: auto; /* Push to center-left */
    }


    /* Couleur de la coche pour les messages reçus non lus */
    .chat-received .bi-check2 {
        color: #a0a0a0 !important; /* Un gris légèrement plus foncé pour une meilleure visibilité */
    }
    .star-rating {
        display: flex;
        justify-content: center;
        gap: 12px;
        direction: rtl;           /* Important pour que le hover aille de droite à gauche */
        font-size: 3.2rem;        /* Taille des étoiles */
    }
    .star-rating input {
        display: none;            /* On cache les vrais inputs radio */
    }
    .star-rating label {
        cursor: pointer;
        color: #e0e0e0;           /* Gris par défaut */
        transition: color 0.2s ease;
    }
    /* Étoile remplie quand on clique ou on survole */
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107 !important;   /* Jaune doré */
    }
    /* L’ASTUCE QUI AFFICHE LES ÉTOILES */
    .star-rating label::before {
        content: "★";             /* ← L’ÉTOILE EST ICI ! */
        font-family: "Bootstrap Icons", sans-serif;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }
    .chat-box {
    scroll-behavior: smooth;
    overflow-y: auto;
    max-height: 500px; /* Ou la hauteur de votre choix */
}
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- VARIABLES GLOBALES & ÉLÉMENTS COMMUNS ---
    const chatBox = document.querySelector('.chat-box');
    const currentUserId = {{ auth()->id() }};
    let lastFetchedMessageId = {{ $messages->last() ? $messages->last()->id : '0' }};

    // --- 1. UTILITAIRES ---
    function scrollChatToBottom() {
        if (chatBox) {
            requestAnimationFrame(() => {
                chatBox.scrollTop = chatBox.scrollHeight;
            });
        }
    }

    function formatCurrentTime() {
        const now = new Date();
        return now.getHours().toString().padStart(2, '0') + ':' + 
               now.getMinutes().toString().padStart(2, '0');
    }

    function showAlert(message, type = 'success') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} mt-3 position-fixed top-0 start-50 translate-middle-x z-3 shadow`;
        alertDiv.style.minWidth = '300px';
        alertDiv.textContent = message;
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), type === 'success' ? 3000 : 5000);
    }

    // --- 2. GESTION DU COMPTE À REBOURS ---
    @if(isset($expiresAt) && $expiresAt)
        const timer = document.getElementById('countdown-timer');
        if (timer) {
            const expiresAt = new Date('{{ $expiresAt->format('Y-m-d H:i:s') }}').getTime();
            const interval = setInterval(() => {
                const now = new Date().getTime();
                const distance = expiresAt - now;

                if (distance <= 0) {
                    timer.innerHTML = '<span class="text-danger fs-1 fw-bold">EXPIRÉ</span>';
                    const card = timer.closest('.card');
                    if (card) card.classList.add('border-danger', 'border-5', 'shadow-danger');
                    clearInterval(interval);
                    return;
                }

                const d = Math.floor(distance / 86400000);
                const h = Math.floor((distance % 86400000) / 3600000);
                const m = Math.floor((distance % 3600000) / 60000);
                const s = Math.floor((distance % 60000) / 1000);
                timer.innerHTML = `${d > 0 ? d + 'j ' : ''}${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
            }, 1000);
        }
    @endif

    // --- 3. GESTION DES MODALES (Offres & Paiement) ---
   const initModal = (modalId, formId, isAccept = true) => {
        const modalEl = document.getElementById(modalId);
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const offerId = button.getAttribute('data-offer-id');
            const buyerName = button.getAttribute('data-buyer-name');
            const form = this.querySelector(`#${formId}`);
            
            // Mise à jour de l'URL d'action dynamiquement
            const actionType = isAccept ? 'accept' : 'reject';
            form.action = `/offers/${offerId}/${actionType}`;

            // Remplissage des champs visuels
            const nameSpan = this.querySelector(isAccept ? '#accept_buyer_name' : '#reject_buyer_name');
            if (nameSpan) nameSpan.textContent = buyerName;

            if (isAccept) {
                const amount = button.getAttribute('data-amount');
                const amountDisplay = this.querySelector('#accept_amount_display');
                if (amountDisplay) amountDisplay.textContent = amount + ' €';
            }
        });
    };

    initModal('acceptOfferModal', 'acceptForm', true);
    initModal('rejectOfferModal', 'rejectForm', false);

    // --- 4. CHAT : ENVOI DE MESSAGE ---
    const chatForm = document.getElementById('chatForm');
    if (chatForm) {
        const textarea = chatForm.querySelector('textarea[name="content"]');
        const attachmentInput = chatForm.querySelector('input[name="attachment"]');
        const filePreview = document.getElementById('filePreview');

        attachmentInput?.addEventListener('change', function() {
            if (this.files.length) {
                document.getElementById('fileName').textContent = this.files[0].name;
                filePreview.classList.remove('d-none');
            }
        });

        document.getElementById('removeFile')?.addEventListener('click', () => {
            attachmentInput.value = '';
            filePreview.classList.add('d-none');
        });

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = chatForm.querySelector('button[type="submit"]');
            btn.disabled = true;

            try {
                const response = await fetch(chatForm.action, {
                    method: 'POST',
                    body: new FormData(chatForm),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message);

                data.message.created_at_formatted = formatCurrentTime();
                appendMessage(data.message);
                chatForm.reset();
                filePreview.classList.add('d-none');
                scrollChatToBottom();
            } catch (err) {
                showAlert(err.message, 'danger');
            } finally {
                btn.disabled = false;
            }
        });
    }

    function appendMessage(message) {
        if (document.querySelector(`[data-message-id="${message.id}"]`)) return;

        const isSender = message.sender.id === currentUserId;
        const checkIcon = message.read ? '<i class="bi bi-check2-all text-info"></i>' : '<i class="bi bi-check2 text-muted"></i>';
        
        let attachmentHtml = '';
        if (message.attachment_url) {
            const ext = message.attachment_url.split('.').pop().toLowerCase();
            attachmentHtml = ['jpg', 'jpeg', 'png', 'gif'].includes(ext) 
                ? `<div class="mt-2"><img src="${message.attachment_url}" class="img-fluid rounded" style="max-width:200px;"></div>`
                : `<div class="mt-2"><a href="${message.attachment_url}" target="_blank" class="text-white-50 small"><i class="bi bi-paperclip"></i> Fichier ${ext.toUpperCase()}</a></div>`;
        }

        const html = `
            <div class="d-flex ${isSender ? 'justify-content-end' : 'justify-content-start'} mb-3" data-message-id="${message.id}">
                <div class="${isSender ? 'bg-primary text-white' : 'bg-light'} p-2 rounded chat-message shadow-sm" style="max-width: 80%;">
                    <div>${message.content}</div>
                    ${attachmentHtml}
                    <div class="small ${isSender ? 'text-white-50 text-end' : 'text-muted text-start'} mt-1">
                        ${message.created_at_formatted} ${isSender ? checkIcon : ''}
                    </div>
                </div>
            </div>`;
        chatBox.insertAdjacentHTML('beforeend', html);
    }

    // --- 5. POLLING DES MESSAGES (Chaque 5s) ---
    setInterval(() => {
        const recipId = document.querySelector('input[name="recipient_id"]')?.value;
        const artId = document.querySelector('input[name="article_id"]')?.value;
        if (!recipId || !artId) return;

        fetch(`/messages/article/${artId}/latest?interlocutor_id=${recipId}&last_message_id=${lastFetchedMessageId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.read_ids) {
                data.read_ids.forEach(id => {
                    const icon = document.querySelector(`[data-message-id="${id}"] .bi-check2`);
                    if (icon) {
                        icon.classList.replace('bi-check2', 'bi-check2-all');
                        icon.classList.add('text-info');
                    }
                });
            }
            if (data.messages?.length > 0) {
                data.messages.forEach(msg => {
                    if (msg.sender.id !== currentUserId) appendMessage(msg);
                });
                lastFetchedMessageId = data.last_message_id;
                scrollChatToBottom();
            }
        });
    }, 5000);

    // --- 6. INDICATEUR DE FRAPPE (Pusher/Echo) ---
    if (window.Echo) {
        const chatInput = document.getElementById('messageContent');
        const typingIndicator = document.getElementById('typingIndicator');
        const artId = document.querySelector('input[name="article_id"]')?.value;
        const recipId = document.querySelector('input[name="recipient_id"]')?.value;

        if (chatInput && artId && recipId) {
            const channelId = [currentUserId, parseInt(recipId)].sort((a,b) => a-b);
            Echo.private(`chat.${artId}.${channelId[0]}.${channelId[1]}`)
                .listen('.user.typing', (e) => {
                    if (e.userId !== currentUserId) {
                        typingIndicator.textContent = e.isTyping ? `${e.userName} écrit...` : '';
                        typingIndicator.classList.toggle('d-none', !e.isTyping);
                    }
                });

            let typingTimeout;
            chatInput.addEventListener('input', () => {
                sendTypingStatus(true);
                clearTimeout(typingTimeout);
                typingTimeout = setTimeout(() => sendTypingStatus(false), 2000);
            });
        }
    }

    function sendTypingStatus(isTyping) {
        fetch('{{ route('conversation.typing') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                article_id: document.querySelector('input[name="article_id"]').value,
                recipient_id: document.querySelector('input[name="recipient_id"]').value,
                is_typing: isTyping
            })
        }).catch(() => {});
    }

    // --- INITIALISATION FINALE ---
    scrollChatToBottom();
    window.addEventListener('load', scrollChatToBottom);
});
</script>
@endpush