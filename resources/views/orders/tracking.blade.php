@extends('layouts.app2')

@section('content')
<div class="tracking-v1-shell">

    <div class="tracking-v1-header">
        <a href="{{ route('user.purchases') }}" class="tracking-v1-back">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div>
            <p class="tracking-v1-kicker mb-1">Suivi commande</p>
            <h1 class="tracking-v1-title mb-0">Commande #{{ $order->id }}</h1>
        </div>
    </div>

    <div class="tracking-v1-body">

        <div class="tracking-v1-card tracking-v1-product">
            <div class="tracking-v1-product-row">
                <div class="tracking-v1-product-media">
                    @if($order->article && $order->article->photos->isNotEmpty())
                        <img src="{{ $order->article->photos->first()->url }}"
                             alt="{{ $order->article->name }}"
                             class="tracking-v1-product-image">
                    @else
                        <div class="tracking-v1-product-placeholder">
                            <i class="bi bi-bag"></i>
                        </div>
                    @endif
                </div>

                <div class="tracking-v1-product-content">
                    <p class="tracking-v1-label mb-1">Article</p>
                    <h2 class="tracking-v1-product-title mb-2">
                        {{ $order->article->name ?? 'Article non spécifié' }}
                    </h2>
                    <div class="tracking-v1-price">
                        {{ number_format(($order->total_amount ?? 0) / 100, 2, ',', ' ') }} €
                    </div>
                </div>
            </div>
        </div>

        <div class="tracking-v1-card">
            <div class="tracking-v1-card-head d-flex justify-content-between align-items-center">
                <h3 class="tracking-v1-card-title mb-0">Suivi de la transaction</h3>
                <span class="tracking-v1-pill">Étapes</span>
            </div>

            <div class="tracking-v1-timeline">

                <div class="tracking-v1-step {{ $currentStep > 1 ? 'is-done' : ($currentStep === 1 ? 'is-current' : '') }}">
                    <div class="tracking-v1-step-dot"><i class="bi bi-credit-card"></i></div>
                    <div class="tracking-v1-step-body">
                        <p class="tracking-v1-step-title mb-1">Paiement validé</p>
                        <p class="tracking-v1-step-text mb-0">Votre paiement est bien enregistré et sécurisé.</p>
                    </div>
                </div>

                <div class="tracking-v1-step {{ $currentStep > 2 ? 'is-done' : ($currentStep === 2 ? 'is-current' : '') }}">
                    <div class="tracking-v1-step-dot"><i class="bi bi-person-check"></i></div>
                    <div class="tracking-v1-step-body">
                        <p class="tracking-v1-step-title mb-1">Attente de validation vendeur</p>
                        <p class="tracking-v1-step-text mb-0">Le vendeur doit confirmer la remise et proposer un rendez-vous.</p>
                    </div>
                </div>

                <div class="tracking-v1-step {{ $currentStep > 3 ? 'is-done' : ($currentStep === 3 ? 'is-current' : '') }}">
                    <div class="tracking-v1-step-dot"><i class="bi bi-calendar-event"></i></div>
                    <div class="tracking-v1-step-body">
                        <p class="tracking-v1-step-title mb-1">Proposition de rendez-vous</p>
                        <p class="tracking-v1-step-text mb-0">
                            @if($latestProposedAppointment)
                                Une proposition est en attente pour le
                                <strong>{{ \Carbon\Carbon::parse($latestProposedAppointment->appointment_at)->format('d/m/Y à H:i') }}</strong>.
                            @else
                                Une date et une heure seront proposées directement dans la discussion.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="tracking-v1-step {{ $currentStep > 4 ? 'is-done' : ($currentStep === 4 ? 'is-current' : '') }}">
                    <div class="tracking-v1-step-dot"><i class="bi bi-check2-square"></i></div>
                    <div class="tracking-v1-step-body">
                        <p class="tracking-v1-step-title mb-1">Confirmation du rendez-vous</p>
                        <p class="tracking-v1-step-text mb-0">
                            @if($acceptedAppointment)
                                Rendez-vous confirmé pour le
                                <strong>{{ \Carbon\Carbon::parse($acceptedAppointment->appointment_at)->format('d/m/Y à H:i') }}</strong>.
                            @else
                                Vous validerez la proposition du vendeur pour bloquer la rencontre.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="tracking-v1-step {{ $currentStep === 5 ? 'is-current' : '' }} {{ $currentStep > 5 ? 'is-done' : '' }}">
                    <div class="tracking-v1-step-dot"><i class="bi bi-box-seam"></i></div>
                    <div class="tracking-v1-step-body">
                        <p class="tracking-v1-step-title mb-1">Remise de l’article</p>
                        <p class="tracking-v1-step-text mb-0">L’article est remis en main propre et la transaction est finalisée.</p>
                    </div>
                </div>

            </div>
        </div>

        @if($acceptedAppointment || $latestProposedAppointment)
            <div class="tracking-v1-card">
                <div class="tracking-v1-card-head">
                    <h3 class="tracking-v1-card-title mb-0">Rendez-vous</h3>
                </div>

                @if($acceptedAppointment)
                    <div class="tracking-v1-meeting-box success">
                        <div class="tracking-v1-meeting-icon">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <div>
                            <p class="tracking-v1-meeting-title mb-1">Rendez-vous confirmé</p>
                            <p class="tracking-v1-meeting-text mb-0">
                                {{ \Carbon\Carbon::parse($acceptedAppointment->appointment_at)->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                    </div>
                @elseif($latestProposedAppointment)
                    <div class="tracking-v1-meeting-box pending">
                        <div class="tracking-v1-meeting-icon">
                            <i class="bi bi-calendar2-event"></i>
                        </div>
                        <div>
                            <p class="tracking-v1-meeting-title mb-1">Rendez-vous proposé</p>
                            <p class="tracking-v1-meeting-text mb-0">
                                {{ \Carbon\Carbon::parse($latestProposedAppointment->appointment_at)->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div class="tracking-v1-actions">
            @if(isset($order->conversation))
                <a href="{{ route('messages.show_conversation', ['conversation' => $order->conversation->id]) }}"
                   class="tracking-v1-btn tracking-v1-btn-primary">
                    <i class="bi bi-chat-dots-fill me-2"></i>Ouvrir la discussion
                </a>
            @endif

            <a href="{{ route('user.purchases') }}" class="tracking-v1-btn tracking-v1-btn-secondary">
                Retour à mes achats
            </a>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --tv1-bg: #f6f8fc;
    --tv1-surface: rgba(255,255,255,0.94);
    --tv1-text: #0f172a;
    --tv1-muted: #64748b;
    --tv1-border: #e2e8f0;
    --tv1-shadow: 0 12px 36px rgba(15, 23, 42, 0.06);
    --tv1-radius-xl: 28px;
    --tv1-radius-lg: 22px;
    --tv1-green: #16a34a;
    --tv1-green-soft: #dcfce7;
    --tv1-blue: #2563eb;
    --tv1-blue-soft: #dbeafe;
    --tv1-orange: #ea580c;
    --tv1-orange-soft: #ffedd5;
}

.tracking-v1-shell {
    min-height: 100vh;
    max-width: 560px;
    margin: 0 auto;
    background:
        radial-gradient(circle at top right, rgba(37,99,235,0.08), transparent 24%),
        radial-gradient(circle at top left, rgba(22,163,74,0.07), transparent 24%),
        linear-gradient(180deg, #fbfcff 0%, var(--tv1-bg) 100%);
}

.tracking-v1-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 22px 14px 12px;
}

.tracking-v1-back {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    background: white;
    border: 1px solid var(--tv1-border);
    color: var(--tv1-text);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}

.tracking-v1-kicker {
    font-size: .78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--tv1-muted);
}

.tracking-v1-title {
    font-size: 1.5rem;
    font-weight: 900;
    letter-spacing: -.04em;
    color: var(--tv1-text);
}

.tracking-v1-body {
    padding: 0 12px 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.tracking-v1-card {
    background: var(--tv1-surface);
    border: 1px solid rgba(226,232,240,.84);
    border-radius: var(--tv1-radius-xl);
    box-shadow: var(--tv1-shadow);
    padding: 16px;
}

.tracking-v1-product-row {
    display: grid;
    grid-template-columns: 82px 1fr;
    gap: 14px;
}

.tracking-v1-product-media {
    width: 82px;
    height: 82px;
    border-radius: 20px;
    overflow: hidden;
    background: #eef2f7;
}

.tracking-v1-product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tracking-v1-product-placeholder {
    width: 100%;
    height: 100%;
    display:flex;
    align-items:center;
    justify-content:center;
    color: var(--tv1-muted);
    font-size: 1.4rem;
}

.tracking-v1-label {
    font-size: .76rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--tv1-muted);
}

.tracking-v1-product-title {
    font-size: 1.06rem;
    line-height: 1.25;
    font-weight: 850;
    color: var(--tv1-text);
}

.tracking-v1-price {
    font-size: 1.45rem;
    font-weight: 900;
    letter-spacing: -.04em;
    color: var(--tv1-text);
}

.tracking-v1-card-title {
    font-size: .98rem;
    font-weight: 850;
    color: var(--tv1-text);
}

.tracking-v1-pill {
    background: var(--tv1-blue-soft);
    color: var(--tv1-blue);
    border-radius: 999px;
    padding: 6px 12px;
    font-size: .74rem;
    font-weight: 800;
}

.tracking-v1-timeline {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-top: 10px;
}

.tracking-v1-step {
    display: grid;
    grid-template-columns: 38px 1fr;
    gap: 12px;
    position: relative;
    opacity: .65;
}

.tracking-v1-step:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 18px;
    top: 38px;
    width: 2px;
    height: calc(100% + 2px);
    background: #e5e7eb;
}

.tracking-v1-step.is-done,
.tracking-v1-step.is-current {
    opacity: 1;
}

.tracking-v1-step.is-done::after {
    background: #bbf7d0;
}

.tracking-v1-step-dot {
    width: 38px;
    height: 38px;
    border-radius: 14px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: #f8fafc;
    border: 1px solid var(--tv1-border);
    color: var(--tv1-muted);
    z-index: 1;
}

.tracking-v1-step.is-done .tracking-v1-step-dot {
    background: var(--tv1-green-soft);
    color: var(--tv1-green);
    border-color: rgba(22,163,74,.15);
}

.tracking-v1-step.is-current .tracking-v1-step-dot {
    background: var(--tv1-blue-soft);
    color: var(--tv1-blue);
    border-color: rgba(37,99,235,.16);
    box-shadow: 0 0 0 6px rgba(37,99,235,.08);
}

.tracking-v1-step-title {
    font-size: .95rem;
    font-weight: 850;
    color: var(--tv1-text);
}

.tracking-v1-step-text {
    color: var(--tv1-muted);
    font-size: .9rem;
    line-height: 1.45;
}

.tracking-v1-meeting-box {
    display: grid;
    grid-template-columns: 42px 1fr;
    gap: 12px;
    align-items: start;
    border-radius: 18px;
    padding: 14px;
}

.tracking-v1-meeting-box.success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
}

.tracking-v1-meeting-box.pending {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
}

.tracking-v1-meeting-icon {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: white;
}

.tracking-v1-meeting-title {
    font-size: .94rem;
    font-weight: 850;
    color: var(--tv1-text);
}

.tracking-v1-meeting-text {
    color: var(--tv1-muted);
    font-size: .92rem;
}

.tracking-v1-actions {
    display: grid;
    gap: 10px;
}

.tracking-v1-btn {
    width: 100%;
    border-radius: 18px;
    padding: 14px 16px;
    text-align: center;
    text-decoration: none;
    font-weight: 850;
    font-size: .95rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.tracking-v1-btn-primary {
    background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
    color: white;
}

.tracking-v1-btn-primary:hover {
    color: white;
}

.tracking-v1-btn-secondary {
    background: white;
    color: var(--tv1-text);
    border: 1px solid var(--tv1-border);
}

.tracking-v1-btn-secondary:hover {
    color: var(--tv1-text);
}
</style>
@endpush