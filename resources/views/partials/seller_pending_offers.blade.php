{{-- resources/views/partials/seller_accepted_offer_pending_payment.blade.php --}}
@php
    $acceptedOffers = $article->offers()
        ->where('is_accepted', true)
        ->where('status', '!=', 'paid')
        ->whereHas('transaction', fn($q) => $q->where('status', '!=', 'paid'))
        ->orWhere(function($q) {
            $q->where('is_accepted', true)
              ->whereDoesntHave('transaction');
        })
        ->with('user')
        ->latest()
        ->get();
@endphp

@if($acceptedOffers->isNotEmpty())
    <div class="border rounded-3 p-4 bg-warning bg-opacity-10 mt-4">
        <h6 class="text-warning mb-4 fw-bold">
            <i class="bi bi-clock-history me-2"></i>
            Offre acceptée – En attente de paiement ({{ $acceptedOffers->count() }})
        </h6>

        @foreach($acceptedOffers as $offer)
            @php
                $acceptedAt = \Carbon\Carbon::parse($offer->accepted_at);
                $expiresAt  = $acceptedAt->addHours(48);
                $remaining  = now()->diffForHumans($expiresAt, \Carbon\CarbonInterface::DIFF_ABSOLUTE);
            @endphp

            <div class="bg-white rounded shadow-sm p-4 mb-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $offer->user->avatar ?? asset('images/avatar.png') }}"
                             class="rounded-circle"
                             style="width:50px;height:50px;"
                             alt="{{ $offer->user->name }}">

                        <div>
                            <strong>{{ $offer->user->name }}</strong>
                            <p class="mb-1 text-success fs-5 fw-bold">
                                {{ number_format($offer->amount, 0, ',', ' ') }} €
                            </p>
                            <small class="text-muted">
                                Acceptée le {{ $acceptedAt->format('d/m/Y à H:i') }}
                            </small>
                        </div>
                    </div>

                    <div class="text-end">
                        <div class="mb-2">
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-hourglass-split"></i>
                                Expire dans {{ $remaining }}
                            </span>
                        </div>
                        <div class="text-muted small">
                            En attente du paiement de l’acheteur
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif