{{-- resources/views/partials/handover_actions.blade.php --}}
{{-- Partial universel : fonctionne pour VENDEUR et ACHETEUR --}}

@php
    $latestAppointment = $shipping->handoverAppointments()
        ->whereIn('status', ['proposed', 'accepted'])
        ->latest('appointment_at')
        ->first();

    $date = $latestAppointment?->appointment_at
        ? \Carbon\Carbon::parse($latestAppointment->appointment_at)
        : null;

    // Qui est l'utilisateur connecté ?
    $isSeller = Auth::id() === $article->user_id;
    $isBuyer  = $order && Auth::id() === $order->user_id;

    // Qui a fait la dernière proposition ?
    $lastProposerIsSeller = $latestAppointment?->proposed_by === 'seller';
    $lastProposerIsBuyer  = $latestAppointment?->proposed_by === 'buyer';

    // L'utilisateur connecté est-il celui qui a proposé en dernier ?
    $iAmTheLastProposer = ($isSeller && $lastProposerIsSeller) || ($isBuyer && $lastProposerIsBuyer);
    $otherIsWaiting     = $latestAppointment && ! $iAmTheLastProposer && $latestAppointment->status === 'proposed';
@endphp

<div class="border rounded-3 p-4 bg-light">
    <div class="d-flex align-items-center gap-3 mb-4">
        <i class="bi bi-person-walking fs-2 text-primary"></i>
        <h5 class="mb-0 fw-bold">Remise en main propre</h5>
    </div>

    {{-- 1. RENDEZ-VOUS ACCEPTÉ --}}
    @if($latestAppointment?->status === 'accepted')
        <div class="alert alert-success text-center p-4 mb-4">
            <i class="bi bi-calendar-check-fill fs-1"></i>
            <h5 class="mt-3">Rendez-vous confirmé !</h5>
            <p class="fs-4 mb-0">
                {{ $date->format('d/m/Y') }} à {{ $date->format('H\hi') }}
            </p>
        </div>
{{-- DANS LE BLOC @elseif($latestAppointment?->status === 'accepted') --}}
{{-- Juste après le message "Rendez-vous confirmé" --}}

<div class="container my-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-primary text-white text-center py-5">
            <i class="bi bi-shield-check fs-1 mb-3"></i>
            <h3 class="mb-0">Valider la remise</h3>
        </div>

        <div class="card-body text-center py-5 bg-light">
            <div class="row justify-content-center g-4">

                {{-- OPTION 1 : SCANNER AVEC LA CAMÉRA --}}
                <div class="col-md-6">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-success">
                        <i class="bi bi-camera-video fs-1 text-success mb-3"></i>
                        <h5 class="mb-3">Scanner le QR code</h5>
                 <p class="text-muted small mb-4">
    Cliquez pour ouvrir la caméra<br>
    Scannez le QR code de l’acheteur<br>
    <span class="text-danger fw-bold mt-1 d-block">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        Attention : vous devrez être connecté
    </span>
</p>

                       <button type="button" class="btn btn-success btn-lg px-5" onclick="startQrScanner()">
    <i class="bi bi-qr-code-scan me-2"></i>
    Scanner le QR code
</button>
                    </div>
                </div>

                {{-- SÉPARATEUR --}}
                <div class="col-md-1 d-flex align-items-center justify-content-center">
                    <div class="vr text-muted opacity-25" style="height: 200px;"></div>
                    <span class="position-absolute bg-light px-3 text-muted fw-bold">OU</span>
                </div>

                {{-- OPTION 2 : ENTRER LE CODE MANUELLEMENT --}}
                <div class="col-md-5">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-primary">
                        <i class="bi bi-keyboard fs-1 text-primary mb-3"></i>
                        <h5 class="mb-3">Saisir le code</h5>
                        <p class="text-muted small mb-4">
                            Demandez le code à l’acheteur
                        </p>

                        <form method="POST" action="{{ route('handover.confirm-delivery', $shipping->id) }}">
                            @csrf
                            <div class="input-group input-group-lg" style="max-width: 350px; margin: 0 auto;">
                                <input type="text" 
                                       name="validation_code" 
                                       class="form-control text-center fs-3 fw-bold" 
                                       placeholder="ex: HOA3UNPU" 
                                       maxlength="12" 
                                       style="letter-spacing: 8px;"
                                       required>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCANNER QR CODE – VERSION 2025 (moderne, stable, gratuite) --}}
<div id="qr-reader" style="display:none; width:100%; max-width:500px; margin:20px auto; border:2px dashed #007bff; border-radius:10px; padding:20px; background:#f8f9fa;">
    <div id="qr-video-container"></div>
    <div id="qr-result" class="mt-3 alert d-none"></div>
</div>

        <small class="text-muted d-block text-center mt-3">
            Cliquez une fois la remise effectuée
        </small>

    {{-- 2. IL Y A UNE PROPOSITION EN COURS --}}
    @elseif($latestAppointment)
        @if($iAmTheLastProposer)
            {{-- C'EST MOI QUI AI PROPOSÉ → J'attends la réponse de l'autre --}}
            <div class="alert alert-warning text-center p-4">
                <i class="bi bi-clock fs-1"></i>
                <h5>Vous avez proposé :</h5>
                <p class="fs-4 fw-bold">
                    {{ $date->format('d/m/Y') }} à {{ $date->format('H\hi') }}
                </p>
                <p class="text-muted mb-0">En attente de la réponse {{ $isSeller ? "de l’acheteur" : "du vendeur" }}…</p>
            </div>

            {{-- Bouton "Modifier ma proposition" --}}
            <div class="text-center mt-3">
                <button type="button" class="btn btn-outline-primary btn-lg"
                        onclick="document.getElementById('modify-proposal-section').classList.toggle('d-none')">
                    Modifier ma proposition
                </button>
            </div>

            {{-- Formulaire caché pour modifier --}}
            <div id="modify-proposal-section" class="mt-4 p-4 border rounded bg-white d-none">
                <form method="POST" action="{{ route('handover.decline.propose', $latestAppointment->id) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="appointment_date" class="form-control" required
                                   min="{{ now()->addDay()->format('Y-m-d') }}" value="{{ $date->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Heure</label>
                            <input type="time" name="appointment_time" class="form-control" required
                                   value="{{ $date->format('H:i') }}">
                        </div>
                    </div>
                    <div class="mt-3">
                        <textarea name="rejection_reason" class="form-control" rows="2"
                                  placeholder="Motif du changement (facultatif)"></textarea>
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-warning btn-lg">
                            Envoyer la nouvelle proposition
                        </button>
                    </div>
                </form>
            </div>

        @else
            {{-- C'EST L'AUTRE QUI A PROPOSÉ → Je dois répondre --}}
            <div class="alert alert-info p-4 text-center border-start border-primary border-5">
                <i class="bi bi-calendar-plus fs-1"></i>
                <h5 class="mt-3">
                    {{ $isSeller ? "L’acheteur" : "Le vendeur" }} propose :
                </h5>
                <p class="fs-4 fw-bold text-primary">
                    {{ $date->format('d/m/Y') }} à {{ $date->format('H\hi') }}
                </p>
                @if($latestAppointment->rejection_reason)
                    <div class="alert alert-light small mt-3">
                        <strong>Motif :</strong> "{{ $latestAppointment->rejection_reason }}"
                    </div>
                @endif
            </div>

            <div class="d-flex flex-column flex-md-row gap-3">
                <form method="POST" action="{{ route('handover.accept', $latestAppointment->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg flex-fill">
                        Accepter ce créneau
                    </button>
                </form>

                <button type="button" class="btn btn-warning btn-lg flex-fill"
                        onclick="document.getElementById('counter-proposal-section').classList.toggle('d-none')">
                    Proposer une autre date
                </button>
            </div>

            {{-- Contre-proposition --}}
            <div id="counter-proposal-section" class="mt-4 p-4 border rounded bg-white d-none">
                <form method="POST" action="{{ route('handover.decline.propose', $latestAppointment->id) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nouvelle date</label>
                            <input type="date" name="appointment_date" class="form-control" required
                                   min="{{ now()->addDay()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Heure</label>
                            <input type="time" name="appointment_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <textarea name="rejection_reason" class="form-control" rows="2"
                                  placeholder="Motif de la contre-proposition (facultatif)"></textarea>
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-warning btn-lg">
                            Envoyer ma contre-proposition
                        </button>
                    </div>
                </form>
            </div>
        @endif

    {{-- 3. AUCUN RENDEZ-VOUS --}}
    @else
        <p class="text-muted text-center">Aucun créneau proposé pour le moment.</p>
        <a href="{{ route('shipping.schedule.form', $shipping->id) }}" class="btn btn-success btn-lg w-100">
            Proposer un rendez-vous
        </a>
    @endif
</div>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
function startQrScanner() {
    const qrReader = document.getElementById('qr-reader');
    const resultContainer = document.getElementById('qr-result');
    
    qrReader.style.display = 'block';
    resultContainer.classList.add('d-none');

    const html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-video-container",
        { fps: 10, qrbox: { width: 250, height: 250 } },
        false
    );

    html5QrcodeScanner.render(
        (decodedText) => {
            // QR CODE SCANNÉ → VALIDATION
            html5QrcodeScanner.clear();
            qrReader.style.display = 'none';
            window.location.href = decodedText;
        },
        (error) => {
            // Si pas de caméra → on affiche un message clair
            if (error.name === 'NotAllowedError' || error.name === 'NotFoundError') {
                resultContainer.classList.remove('d-none');
                resultContainer.className = 'alert alert-warning text-center';
                resultContainer.innerHTML = `
                    <i class="bi bi-camera-slash fs-1"></i><br>
                    <strong>Aucune caméra détectée</strong><br>
                    Entrez le code manuellement ou utilisez un autre appareil
                `;
            }
        }
    );
}
</script>