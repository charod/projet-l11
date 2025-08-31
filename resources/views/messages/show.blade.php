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


    <hr class="my-4">

    @if($offers->isNotEmpty())
        <div class="mb-4">
            @foreach($offers as $offer)
                @auth
                    @if(!$offer->is_accepted && !$offer->is_rejected && Auth::id() === $article->user_id)
                        <button class="btn btn-outline-warning btn-sm offer-btn mb-2"
                                data-offer-id="{{ $offer->id }}"
                                data-amount="{{ number_format($offer->amount, 2, ',', ' ') }}"
                                data-message="{{ $offer->message }}">
                            Offre de {{ number_format($offer->amount, 2, ',', ' ') }} €
                        </button>
                    @endif
                @endauth
            @endforeach
        </div>
    @endif

    {{-- Section 2: Offres traitées (acceptées/rejetées/en attente de confirmation) --}}
    @if($offers->isNotEmpty())
        @php
            $processedOffers = $offers->filter(fn($offer) => $offer->is_accepted || $offer->is_rejected || $offer->status === 'pending');
        @endphp

        @if($processedOffers->isNotEmpty())
            <div class="mb-4">
                @foreach($processedOffers as $offer)
                    <div class="d-flex align-items-center justify-content-between mb-2 p-2 border rounded bg-light">
                        <div>
                            <strong>{{ number_format($offer->amount, 2, ',', ' ') }} €</strong>
                            <span class="text-muted small d-block">{{ $offer->message }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            @if($offer->is_accepted)
                                <span class="badge bg-success me-2">Acceptée</span>
                                @auth
                                    @if(Auth::id() === $offer->user_id)
                                        @if($offer->status === 'pending')
                                            <span class="badge bg-warning me-2">Paiement en attente</span>
                                        @elseif($offer->status === 'paid')
                                            <span class="badge bg-info me-2">Payé</span>
                                        @else
                                            <a href="{{ route('payment.form', ['offer' => $offer->id, 'article_id' => $article->id]) }}"
                                               class="btn btn-primary btn-sm">
                                                Payer
                                            </a>
                                        @endif
                                    @elseif(Auth::id() === $article->user_id)
                                        @if($offer->status === 'pending')
                                            <span class="badge bg-warning me-2">En attente de confirmation</span>
                                            <button class="btn btn-success btn-sm ms-2"
                                                    data-bs-toggle="modal" data-bs-target="#confirmPaymentModal"
                                                    data-offer-id="{{ $offer->id }}">
                                                Confirmer
                                            </button>
                                        @elseif($offer->status === 'paid')
                                            <span class="badge bg-info me-2">Confirmé</span>
                                        @else
                                            <span class="badge bg-secondary me-2">En attente de paiement</span>
                                        @endif
                                    @endif
                                @endauth
                            @elseif($offer->is_rejected)
                                <span class="badge bg-danger">Refusée</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif

    {{-- Call to action buttons --}}
   <div class="d-flex gap-2 mb-4">
    @auth
        @php
            $isSeller = Auth::id() === $article->user_id;
            $articleStatus = strtolower($article->status->value);
            $shipping = $article->shipping ?? null;
            $order = $article->order ?? null;
            $isDelivered = $articleStatus === 'delivered';
        @endphp

        {{-- Logique pour le VENDEUR --}}
        @if($isSeller)
            @if($isDelivered)
                <div class="alert alert-success w-100 mb-0">
                    <i class="bi bi-check-circle-fill me-2"></i> Commande clôturée - Livraison confirmée
                </div>
            @elseif($articleStatus === 'shipped')
                {{-- Formulaire pour confirmer la livraison par le vendeur --}}
                <form method="POST" action="{{ route('articles.confirm_delivery', $article->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="code" class="form-label">Code de validation reçu de l'acheteur</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-box-check me-2"></i> Confirmer la livraison
                    </button>
                </form>
                {{-- Lien pour le bon de livraison --}}
                @if ($shipping && $shipping->status === 'generated' && $shipping->label_url)
                    <div class="mt-4">
                        <a href="{{ route('shipping.label', $shipping) }}" target="_blank" class="btn btn-primary btn-lg">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Voir le bon de livraison
                        </a>
                    </div>
                @endif
            @else
                {{-- Logique pour les offres et paiements du vendeur --}}
                @php
                    $acceptedOfferForSeller = $offers->where('is_accepted', true)->first();
                    $pendingOffersForSeller = $offers->where('is_accepted', false)->where('is_rejected', false)->isNotEmpty();
                    $isPaid = $acceptedOfferForSeller && strtolower($acceptedOfferForSeller->status->value) === 'paid';
                @endphp
                @if($isPaid)
                    <a href="{{ route('articles.confirm_availability', ['article' => $article->id]) }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-2"></i> Article payé — confirmer disponibilité
                    </a>
                @elseif($acceptedOfferForSeller)
                    <span class="btn btn-success btn-lg disabled">
                        <i class="bi bi-check-circle me-2"></i> Offre acceptée (en attente paiement acheteur)
                    </span>
                @elseif($pendingOffersForSeller)
                    <span class="btn btn-info btn-lg disabled">
                        Offres en attente de votre réponse
                    </span>
                @else
                    <span class="btn btn-secondary btn-lg disabled">
                        Aucune offre reçue
                    </span>
                @endif
            @endif

        {{-- Logique pour l'ACHETEUR (utilisateur connecté mais pas le vendeur) --}}
        @else
            @php
                $currentUserOffer = Auth::user()->offers->where('article_id', $article->id)->first();
            @endphp
            
            @if($articleStatus === 'shipped' && $shipping)
                <a href="{{ route('shipping.tracking', ['shipping' => $shipping->id]) }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-truck me-2"></i> Suivre la commande
                </a>
                
            @elseif($isDelivered && $order)
                <div class="d-flex gap-2 w-100">
                    @if($order->status === 'delivered' && $order->shipped)
                        <form method="POST" action="{{ route('orders.confirm-reception', $order->id) }}" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-check-circle me-2"></i> Confirmer la réception
                            </button>
                        </form>
                        <button class="btn btn-outline-danger btn-lg" data-bs-toggle="modal" data-bs-target="#returnModal">
                            <i class="bi bi-arrow-return-left me-2"></i> Demander un retour
                        </button>
                    @else
                       
                         <form method="POST" action="#" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-check-circle me-2"></i> Confirmer la réception
                            </button>
                        </form>
                        <button class="btn btn-outline-danger btn-lg" data-bs-toggle="modal" data-bs-target="#returnModal">
                            <i class="bi bi-arrow-return-left me-2"></i> Demander un retour
                        </button>
                    @endif
                </div>
            @elseif($currentUserOffer)
                @if($currentUserOffer->is_accepted)
                    @php
                        $status = $currentUserOffer->status;
                        $isPaid = ($status instanceof \App\Enums\OrderStatus) ? $status === \App\Enums\OrderStatus::PAID : strtolower($status) === strtolower(\App\Enums\OrderStatus::PAID->value);
                        $isPendingPayment = ($status instanceof \App\Enums\OrderStatus) ? $status === \App\Enums\OrderStatus::PENDING_PAYMENT : strtolower($status) === strtolower(\App\Enums\OrderStatus::PENDING_PAYMENT->value);
                    @endphp
                    @if($isPaid)
                        <span class="btn btn-info btn-lg disabled">
                            <i class="bi bi-check-circle me-2"></i> Offre payée (en attente vendeur)
                        </span>
                    @elseif($isPendingPayment)
                        <a href="{{ route('payment.form', ['offer' => $currentUserOffer->id, 'article_id' => $article->id]) }}" class="btn btn-success btn-lg">
                            <i class="bi bi-cash-coin me-2"></i> Payer l'offre acceptée ({{ number_format($currentUserOffer->amount, 2, ',', ' ') }} €)
                        </a>
                    @else
                        <a href="{{ route('payment.form', ['offer' => $currentUserOffer->id, 'article_id' => $article->id]) }}" class="btn btn-success btn-lg">
                            <i class="bi bi-cash-coin me-2"></i> Payer l'offre acceptée ({{ number_format($currentUserOffer->amount, 2, ',', ' ') }} €)
                        </a>
                    @endif
                @elseif($currentUserOffer->is_rejected)
                    <button class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#offerModal">
                        <i class="bi bi-tag me-2"></i> Faire une nouvelle offre
                    </button>
                @else
                    <span class="btn btn-secondary btn-lg disabled">
                        <i class="bi bi-hourglass-split me-2"></i> Offre en attente de réponse du vendeur
                    </span>
                @endif
            @else
                {{-- Aucune offre faite par l'acheteur --}}
                <a href="{{ route('payment.direct', ['article' => $article->id]) }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-cart-fill"></i> Acheter cet article ({{ number_format($article->price, 2, ',', ' ') }} €)
                </a>
                <button class="btn btn-outline-success btn-lg" data-bs-toggle="modal" data-bs-target="#offerModal">
                    <i class="bi bi-tag me-2"></i> Faire une offre
                </button>
            @endif
        @endif
    @else
        {{-- VISITEUR non connecté --}}
        <a href="{{ route('payment.direct', ['article' => $article->id]) }}" class="btn btn-primary btn-lg">
            <i class="bi bi-cart-fill"></i> Acheter cet article ({{ number_format($article->price, 2, ',', ' ') }} €)
        </a>
        <button class="btn btn-outline-success btn-lg" data-bs-toggle="modal" data-bs-target="#offerModal">
            <i class="bi bi-tag me-2"></i> Faire une offre
        </button>
    @endauth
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

    <div class="modal fade" id="offerActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="offerActionForm" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="offer_id" id="offer_id">
                <div class="modal-header">
                    <h5 class="modal-title">Offre de <span id="offerAmount"></span> €</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="offerMessage" class="mb-3"></p>
                    <div class="text-center">
                        <button type="submit" name="action" value="accept" class="btn btn-success me-2">
                            Accepter
                        </button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger">
                            Refuser
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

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
        {{-- Nous allons gérer la soumission via JavaScript --}}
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
</style>
@endpush
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Initialisation des modales de paiement ---
        const confirmPaymentModal = document.getElementById('confirmPaymentModal');
        if (confirmPaymentModal) {
            confirmPaymentModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const offerId = button.getAttribute('data-offer-id');
                const form = confirmPaymentModal.querySelector('#confirmPaymentForm');
                const offerIdInput = form.querySelector('#offerIdToConfirm');
                offerIdInput.value = offerId;
                form.action = `/offers/${offerId}/confirm-payment`;
            });
        }

        // --- Appel des fonctions d'initialisation principales ---
        initOfferActions();
        initChatForm();
        initReportForm();
        initTypingIndicator();

        // --- Fonctions d'initialisation spécifiques ---

        function initOfferActions() {
            const offerBtns = document.querySelectorAll('.offer-btn');
            if (!offerBtns.length) return;

            const modal = new bootstrap.Modal(document.getElementById('offerActionModal'));
            const form = document.getElementById('offerActionForm');
            const inputId = document.getElementById('offer_id');
            const spanAmount = document.getElementById('offerAmount');
            const pMessage = document.getElementById('offerMessage');

            offerBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    inputId.value = btn.dataset.offerId;
                    spanAmount.textContent = btn.dataset.amount;
                    pMessage.textContent = btn.dataset.message || 'Pas de message';
                    form.action = `/offers/${btn.dataset.offerId}/action`;
                    modal.show();
                });
            });
        }

        // --- Fonction utilitaire pour formater la date/heure ---
        function formatCurrentTime() {
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            return `${hours}:${minutes}`;
        }

        function initChatForm() {
            const form = document.getElementById('chatForm');
            if (!form) return;

            const textarea = form.querySelector('textarea[name="content"]');
            const chatBox = document.querySelector('.chat-box');
            const attachmentInput = form.querySelector('input[name="attachment"]');
            const filePreview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            const removeFileBtn = document.getElementById('removeFile');

            if (attachmentInput && filePreview && fileName && removeFileBtn) {
                attachmentInput.addEventListener('change', handleFileSelect);
                removeFileBtn.addEventListener('click', removeSelectedFile);
            }

            form.addEventListener('submit', handleFormSubmit);

            function handleFileSelect() {
                if (this.files.length > 0) {
                    fileName.textContent = this.files[0].name;
                    filePreview.classList.remove('d-none');
                }
            }

            function removeSelectedFile() {
                attachmentInput.value = '';
                filePreview.classList.add('d-none');
            }

            async function handleFormSubmit(e) {
                e.preventDefault();
                const content = textarea.value.trim();

                if (!content && (!attachmentInput || attachmentInput.files.length === 0)) {
                    return showError('Veuillez entrer un message ou sélectionner un fichier');
                }

                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.message || 'Erreur lors de l\'envoi du message.');
                    }

                    const data = await response.json();

                    // Correction: Ajout de la propriété created_at_formatted
                    data.message.created_at_formatted = formatCurrentTime();
                    appendMessage(data.message);

                    textarea.value = '';
                    removeSelectedFile();
                    scrollChatToBottom();
                    showSuccess('Message envoyé !');

                } catch (error) {
                    console.error('Erreur:', error);
                    showError(error.message || 'Erreur lors de l\'envoi du message.');
                } finally {
                    btn.disabled = false;
                }
            }

            function appendMessage(message) {
                const isSender = message.sender.id === {{ auth()->id() }};
                const justifyClass = isSender ? 'justify-content-end' : 'justify-content-start';
                const bgClass = isSender ? 'bg-primary text-white' : 'bg-light';
                const timeClass = isSender ? 'text-white-50' : 'text-muted';
                const checkIcon = message.read ? '<i class="bi bi-check2-all text-info"></i>' : '<i class="bi bi-check2 text-muted"></i>';
                const alignmentForTime = isSender ? 'text-end' : 'text-start';

                let attachmentHtml = '';
                if (message.attachment_url) {
                    const ext = message.attachment_url.split('.').pop().toLowerCase();
                    if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                        attachmentHtml = `<div class="mt-2"><img src="${message.attachment_url}" class="img-fluid rounded" style="max-width:200px;"></div>`;
                    } else {
                        const filename = message.attachment_url.substring(message.attachment_url.lastIndexOf('/') + 1);
                        attachmentHtml = `<div class="mt-2"><a href="${message.attachment_url}" target="_blank" class="ms-2 text-decoration-none"><i class="bi bi-paperclip"></i> ${filename} (${ext.toUpperCase()})</a></div>`;
                    }
                }

                const messageHtml = `
                    <div class="d-flex ${justifyClass} mb-3">
                        <div class="${bgClass} p-2 rounded chat-message ${isSender ? 'chat-sent' : 'chat-received'}">
                            ${message.content}
                            <div class="small ${alignmentForTime} mt-1 ${timeClass}">
                                <span class="me-1">${message.created_at_formatted}</span>
                                ${isSender ? checkIcon : ''}
                            </div>
                            ${attachmentHtml}
                        </div>
                    </div>
                `;
                chatBox.insertAdjacentHTML('beforeend', messageHtml);
            }

            // Polling for new messages
            let lastFetchedMessageId = {{ $messages->last() ? $messages->last()->id : '0' }};

            function fetchNewMessages() {
                const interlocutorId = document.querySelector('input[name="recipient_id"]').value;
                const articleId = document.querySelector('input[name="article_id"]').value;

                fetch(`/messages/${articleId}/latest?interlocutor_id=${interlocutorId}&last_message_id=${lastFetchedMessageId}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('La réponse du réseau n\'était pas OK');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.messages.length > 0) {
                            data.messages.forEach(msg => {
                                if (msg.sender.id !== {{ auth()->id() }}) {
                                    appendMessage(msg);
                                }
                            });
                            lastFetchedMessageId = data.last_message_id;
                            scrollChatToBottom();
                        }
                    })
                    .catch(error => console.error('Erreur lors de la récupération des nouveaux messages :', error));
            }

            setInterval(fetchNewMessages, 3000); // Poll toutes les 3 secondes
        } // Fin de initChatForm

        function initReportForm() {
            const reportForm = document.getElementById('reportForm');
            if (!reportForm) return;

            reportForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.disabled = true;

                try {
                    const formData = new FormData(reportForm);
                    const response = await fetch("{{ route('reports.store') }}", {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.message || 'Erreur lors de l\'envoi du signalement.');
                    }

                    const data = await response.json();
                    showSuccess(data.message);

                    const reportModalElement = document.getElementById('reportUserModal');
                    const reportModal = bootstrap.Modal.getInstance(reportModalElement);
                    if (reportModal) {
                        reportModal.hide();
                    }
                    reportForm.reset();

                } catch (error) {
                    console.error('Erreur de signalement:', error);
                    showError(error.message || 'Une erreur inattendue est survenue lors du signalement.');
                } finally {
                    submitBtn.disabled = false;
                }
            });
        }

        function showError(message) {
            const alertDiv = document.createElement('div');
            alertDiv.classList.add('alert', 'alert-danger', 'mt-3');
            alertDiv.textContent = message;
            document.querySelector('.container').prepend(alertDiv);
            setTimeout(() => alertDiv.remove(), 5000);
        }

        function showSuccess(message) {
            const alertDiv = document.createElement('div');
            alertDiv.classList.add('alert', 'alert-success', 'mt-3');
            alertDiv.textContent = message;
            document.querySelector('.container').prepend(alertDiv);
            setTimeout(() => alertDiv.remove(), 3000);
        }

        function scrollChatToBottom() {
            const chatBox = document.querySelector('.chat-box');
            if (chatBox) {
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        }

        function initTypingIndicator() {
            let typingTimer;
            const doneTypingInterval = 1000;
            let isUserCurrentlyTyping = false;
            const chatInput = document.getElementById('messageContent');
            const typingIndicator = document.getElementById('typingIndicator');
            const recipientIdInput = document.querySelector('input[name="recipient_id"]');
            const articleIdInput = document.querySelector('input[name="article_id"]');

            if (!chatInput || !typingIndicator || !window.Echo || !recipientIdInput || !articleIdInput) {
                console.warn("Impossible d'initialiser l'indicateur de frappe. Éléments manquants ou Echo non disponible.");
                return;
            }
            const recipientId = recipientIdInput.value;
            const articleId = articleIdInput.value;
            const currentUserId = {{ auth()->id() }};
            const parsedRecipientId = parseInt(recipientId);
            const parsedArticleId = parseInt(articleId);
            const users = [currentUserId, parsedRecipientId];
            users.sort((a, b) => a - b);
            const channelName = `chat.${parsedArticleId}.${users[0]}.${users[1]}`;
            Echo.private(channelName)
                .listen('.user.typing', (e) => {
                    if (e.userId !== currentUserId) {
                        if (e.isTyping) {
                            typingIndicator.textContent = `${e.userName} est en train d'écrire...`;
                            typingIndicator.classList.remove('d-none');
                        } else {
                            typingIndicator.classList.add('d-none');
                            typingIndicator.textContent = '';
                        }
                    }
                });

            chatInput.addEventListener('keyup', () => {
                clearTimeout(typingTimer);
                if (!isUserCurrentlyTyping) {
                    sendTypingStatus(true);
                    isUserCurrentlyTyping = true;
                }
                typingTimer = setTimeout(() => {
                    sendTypingStatus(false);
                    isUserCurrentlyTyping = false;
                }, doneTypingInterval);
            });
            chatInput.addEventListener('keydown', () => {
                clearTimeout(typingTimer);
            });
            document.getElementById('chatForm').addEventListener('submit', () => {
                clearTimeout(typingTimer);
                if (isUserCurrentlyTyping) {
                    sendTypingStatus(false);
                    isUserCurrentlyTyping = false;
                }
            });

            function sendTypingStatus(isTyping) {
                fetch('{{ route('chat.typing') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            article_id: parsedArticleId,
                            recipient_id: parsedRecipientId,
                            is_typing: isTyping
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erreur lors de l\'envoi du statut de frappe.');
                        }
                        return response.json();
                    })
                    .catch(error => console.error('Erreur sendTypingStatus:', error));
            }
        }
    });
</script>
@endpush