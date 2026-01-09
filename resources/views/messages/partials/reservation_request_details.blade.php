<?php use Illuminate\Support\Facades\Storage; ?>
<div class="card bg-light border p-2 mb-2">
    <div class="d-flex align-items-center mb-2">
        @if($for_sender)
            <i class="bi bi-person-circle fs-4 me-2 text-primary"></i>
            <h6 class="mb-0">Votre demande pour :</h6>
        @else
            <i class="bi bi-person-circle fs-4 me-2 text-secondary"></i>
            <h6 class="mb-0">Demande de {{ $reservationRequest->requester->name }} pour :</h6>
        @endif
    </div>
    <div class="ms-4">
        <p class="mb-1">
            <span class="fw-bold">{{ $reservationRequest->echange->name }}</span>
            <small class="text-muted"> (par {{ $reservationRequest->echange->user->name }})</small>
        </p>
        @if ($reservationRequest->message)
            <p class="small fst-italic mb-1">Message: "{{ Str::limit($reservationRequest->message, 100) }}"</p>
        @endif
        <small class="text-muted d-block">Demandée le {{ $reservationRequest->created_at->format('d/m/Y H:i') }}</small>
    </div>
</div>

<div class="mt-3">
    @if($reservationRequest->status->value === \App\Enums\ReservationRequestStatus::PENDING->value)
        <span class="badge bg-secondary mb-2">Demande en attente</span>
        @if(!$for_sender) {{-- Seulement le propriétaire peut accepter/refuser --}}
            <p class="small text-muted mt-2 mb-1">Voulez-vous accepter cette demande de réservation pour votre article ?</p>
            <form action="{{ route('reservation.accept', $reservationRequest->id) }}" method="POST" class="mb-2">
                @csrf
                <button type="submit" class="btn btn-success btn-sm w-100">Accepter la réservation</button>
            </form>
            <form action="{{ route('reservation.reject', $reservationRequest->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm w-100">Refuser la réservation</button>
            </form>
        @else {{-- Si c'est le demandeur qui regarde sa propre demande --}}
            <p class="small text-muted mt-2 mb-1">En attente de la réponse du propriétaire.</p>
        @endif
    @elseif($reservationRequest->status->value === \App\Enums\ReservationRequestStatus::ACCEPTED->value)
        <span class="badge bg-success">Demande acceptée</span>
        <p class="small text-muted mt-2 mb-1">
            L'article est maintenant réservé.
            @if($for_sender)
                Vous avez {{ $reservationRequest->echange->reservation->expires_at->diffForHumans(null, true, true, 2) }} pour finaliser l'échange.
            @else
                Vous avez accepté la demande de {{ $reservationRequest->requester->name }}.
            @endif
        </p>
        {{-- Ici, vous pourriez ajouter des boutons pour finaliser l'échange si les deux parties l'ont accepté --}}
        {{-- Pour l'instant, nous laissons la confirmation de l'échange dans la vue du proposeur/receveur comme dans votre exemple --}}
    @elseif($reservationRequest->status->value === \App\Enums\ReservationRequestStatus::REJECTED->value)
        <span class="badge bg-danger">Demande refusée</span>
        <p class="small text-muted mt-2 mb-1">Cette demande de réservation a été refusée.</p>
    @endif
</div>