@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white p-3">
                    <h4 class="mb-0">
                        <i class="bi bi-person-check-fill me-2"></i> Rendez-vous de Remise en Main Propre
                    </h4>
                </div>

                <div class="card-body p-4">

                    {{-- Messages flash --}}
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{-- Récupère le DERNIER créneau proposed ou accepted --}}
                    @php
                        $latest = $appointment->shipping->handoverAppointments()
                            ->whereIn('status', ['proposed', 'accepted'])
                            ->latest('appointment_at')
                            ->first();

                        $isBuyerProposal = $latest && $latest->proposed_by === 'buyer' && $latest->status === 'proposed';
                        $isSellerProposal = $latest && $latest->proposed_by === 'seller' && $latest->status === 'proposed';
                        $isAccepted = $latest && $latest->status === 'accepted';

                        $date = \Carbon\Carbon::parse($latest?->appointment_at ?? $appointment->appointment_at);
                    @endphp

                    {{-- 1. RENDEZ-VOUS DÉJÀ ACCEPTÉ (par l'un ou l'autre) --}}
                    @if($isAccepted)
                        <div class="alert alert-success p-4 text-center">
                            <i class="bi bi-check-circle-fill fs-1"></i>
                            <h4 class="mt-3">Rendez-vous confirmé !</h4>
                            <p class="fs-5 mb-0">
                                Le <strong>{{ $date->format('l d F Y') }}</strong> à <strong>{{ $date->format('H\hi') }}</strong>
                            </p>
                        </div>
                        <p class="text-center text-muted">Préparez-vous pour la remise en main propre !</p>

                    {{-- 2. L'ACHETEUR A FAIT UNE CONTRE-PROPOSITION → en attente du vendeur --}}
                    @elseif($isBuyerProposal)
                        <div class="alert alert-info p-4 border-start border-primary border-5">
                            <i class="bi bi-person-fill-up fs-1"></i>
                            <div class="mt-3">
                                <h4 class="text-primary">Votre proposition est envoyée au vendeur</h4>
                                <p class="fs-5 mb-2">
                                    Vous avez proposé le :
                                    <strong class="text-primary">
                                        {{ $date->format('l d F Y') }} à {{ $date->format('H\hi') }}
                                    </strong>
                                </p>
                                @if($latest->rejection_reason)
                                    <small class="text-muted d-block mt-2">
                                        <strong>Motif de votre refus précédent :</strong><br>
                                        "{{ $latest->rejection_reason }}"
                                    </small>
                                @endif
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">En attente...</span>
                            </div>
                            <p class="mt-3 text-muted">
                                <i class="bi bi-hourglass-split me-2"></i>
                                En attente de la réponse du vendeur…
                            </p>
                        </div>

                    {{-- 3. C'EST LE VENDEUR QUI PROPOSE → affichage classique avec boutons --}}
                    @elseif($isSellerProposal || !$latest)
                        <h5 class="text-primary mb-3">
                            Proposition du Vendeur ({{ $appointment->shipping->order->seller->name }})
                        </h5>

                        <div class="alert alert-dark lead p-4">
                            <i class="bi bi-clock-fill me-2"></i>
                            Le vendeur propose le créneau :<br>
                            <strong class="text-success fs-4">
                                {{ $date->format('l d F Y') }} à {{ $date->format('H\hi') }}
                            </strong>
                        </div>

                        <div class="alert alert-info small p-3 mb-4">
                            <i class="bi bi-geo-alt-fill me-1"></i>
                            Lieu de Remise : {{ $appointment->shipping->shipping_address }},
                            {{ $appointment->shipping->shipping_postal_code }} {{ $appointment->shipping->shipping_city }}
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-3">
                            <button type="button"
                                    class="btn btn-success btn-lg flex-fill"
                                    id="accept-button"
                                    data-url="{{ route('handover.accept', $latest?->id ?? $appointment->id) }}">
                                <i class="bi bi-check-circle me-2"></i> J'accepte ce créneau
                            </button>

                            <button type="button"
                                    class="btn btn-warning btn-lg flex-fill"
                                    onclick="document.getElementById('decline-section').classList.toggle('d-none')">
                                <i class="bi bi-x-circle me-2"></i> Refuser et proposer une autre date
                            </button>
                        </div>

                        {{-- Formulaire de contre-proposition --}}
                        <div id="decline-section" class="card card-body bg-light mt-4 {{ $errors->any() ? '' : 'd-none' }}">
                            <h5 class="text-warning">
                                <i class="bi bi-calendar-x me-2"></i> Proposer une nouvelle date
                            </h5>

                            <form method="POST" action="{{ route('handover.decline.propose', $latest?->id ?? $appointment->id) }}">
                                @csrf

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Date <span class="text-danger">*</span></label>
                                        <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror"
                                               required min="{{ now()->format('Y-m-d') }}" value="{{ old('appointment_date') }}">
                                        @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Heure <span class="text-danger">*</span></label>
                                        <input type="time" name="appointment_time" class="form-control @error('appointment_time') is-invalid @enderror"
                                               required value="{{ old('appointment_time') }}">
                                        @error('appointment_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Motif du refus (facultatif)</label>
                                    <textarea name="rejection_reason" class="form-control" rows="2"
                                              placeholder="Ex : Je ne suis pas disponible ce jour-là...">{{ old('rejection_reason') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-warning mt-3">
                                    <i class="bi bi-arrow-repeat me-2"></i> Envoyer ma contre-proposition
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('accept-button');
    if (!btn) return;

    btn.addEventListener('click', async function () {
        const url = btn.dataset.url;
        const token = document.querySelector('meta[name="csrf-token"]')?.content;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Confirmation...';

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await res.json();

            if (res.ok && data.success) {
                window.location.href = data.redirect_url;
            } else {
                throw new Error(data.message || 'Erreur inconnue');
            }
        } catch (err) {
            alert('Erreur : ' + err.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle me-2"></i> J\'accepte ce créneau';
        }
    });
});
</script>
@endsection