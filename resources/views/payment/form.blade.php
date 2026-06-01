@extends('layouts.app2')

@section('content')
<style>
    /* Vos styles existants */
    .details-link {
        cursor: pointer;
        color: #007bff;
        text-decoration: underline;
        font-size: 0.9em;
    }

    .terms-box {
        background-color: #f8f9fa;
        border: 1px solid #ced4da;
        padding: 10px;
        border-radius: 5px;
        font-size: 0.9em;
    }

    .d-none {
        display: none;
    }
    #serviceFeeModal .modal-body h6 {
        font-weight: 600;
        color: #333;
    }

    #serviceFeeModal .bi {
        margin-right: 5px;
    }
    /* Style pour l'erreur */
    .invalid-feedback {
        display: none; /* Initialement caché */
        color: #dc3545;
        font-size: 0.875em;
        margin-top: 0.25rem;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    /* Animation */
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .shake-error {
        animation: shake 0.4s ease-in-out;
    }
</style>
<div class="container py-4">
    <div class="row justify-content-center">
   <div class="col-md-8">
    <div class="card">
        <div class="card-header">Payer pour l'article</div>
        <div class="card-body">

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="mb-3">
                <p>Prix de l’article : <strong>{{ number_format($amount, 2, ',', ' ') }} €</strong></p>
                <p>
                    Frais de service : <strong id="service-fee">{{ number_format($serviceFee, 2, ',', ' ') }} €</strong>
                    <button type="button" class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#serviceFeeModal">
                        <i class="bi bi-info-circle"></i>
                    </button>
                </p>

                {{-- Votre modal de frais de service (Inchangé) --}}
                <div class="modal fade" id="serviceFeeModal" tabindex="-1" aria-labelledby="serviceFeeModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="serviceFeeModalLabel">Détails des frais de service</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h6>Pourquoi des frais de service ?</h6>
                                <p>Nos frais de service couvrent :</p>
                                <ul>
                                    <li>La vérification et la préparation de votre commande</li>
                                    <li>La gestion administrative et logistique</li>
                                    <li>Les garanties supplémentaires incluses</li>
                                </ul>

                                <h6 class="mt-3">Notre garantie "Envoi ou Remboursement"</h6>
                                <p>Nous nous engageons à :</p>
                                <ul>
                                    <li>Expédier votre produit dans les délais annoncés</li>
                                    <li>Vous fournir un suivi détaillé de votre colis</li>
                                    <li><strong>Vous rembourser intégralement les frais de service</strong> si l'envoi n'est pas effectué dans le délai promis</li>
                                </ul>

                                <div class="alert alert-info mt-3">
                                    <i class="bi bi-shield-check"></i> Ces frais ne couvrent pas les frais de port, qui sont calculés séparément.
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">J'ai compris</button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Fin de votre modal --}}

                <p>Frais de livraison : <strong id="shipping-fee">—</strong></p>
                <hr>
                <p class="h5">Montant total : <strong id="total-amount">{{ number_format($initialPaymentButtonAmount, 2, ',', ' ') }} €</strong></p> </div>

            @if (!empty($offer))
                <p class="text-center text-muted">(Offre acceptée #{{ $offer->id ?? '' }} pour "{{ $offer->article->name ?? '' }}")</p>
            @else
                <p class="text-center text-muted">(Achat direct pour "{{ $article->name ?? 'cet article' }}")</p>
            @endif
            @if (!empty($article->package_size_profile))
                <p class="text-center text-muted">Taille de colis estimée par le vendeur : <strong>{{ config("shipping.package_profiles.{$article->package_size_profile}.label") ?? 'Non définie' }}</strong></p>
            @else
                <p class="text-center text-warning">Le vendeur n'a pas défini la taille de colis pour cet article. Les frais de port peuvent être inexacts.</p>
            @endif

            <form id="payment-form">
                @csrf

                <input type="hidden" name="article_id" value="{{ $article->id ?? '' }}">
                @if (!empty($offer))
                    <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                @endif
                
                {{-- AJOUTS CLÉS: Transmettre le prix de base et les frais de service précalculés --}}
                <input type="hidden" name="base_amount_override" value="{{ $amount }}">
                <input type="hidden" name="service_fee_override" value="{{ $serviceFee }}">
                
                {{-- CE CHAMP 'amount' SERA MIS À JOUR DYNAMIQUE PAR JS --}}
                <input type="hidden" name="amount" value="{{ round($initialPaymentButtonAmount * 100) }}">

                <h5>Adresse de livraison</h5>
                <input type="text" name="shipping_address" id="shipping_address" class="form-control mb-2" required placeholder="Adresse complète" value="{{ Auth::user()->address1 ?? '' }}">
                <div class="invalid-feedback">Veuillez entrer une adresse de livraison.</div>
                <input type="text" name="shipping_postal_code" id="shipping_postal_code" class="form-control mb-2" required placeholder="Code postal" value="{{ Auth::user()->postal_code ?? '' }}">
                <div class="invalid-feedback">Veuillez entrer un code postal.</div>
                <input type="text" name="shipping_city" id="shipping_city" class="form-control mb-2" required placeholder="Ville" value="{{ Auth::user()->city_name ?? '' }}">
                <div class="invalid-feedback">Veuillez entrer une ville.</div>

                <label for="shipping_country">Pays</label>
                <select name="shipping_country" id="shipping_country" class="form-control mb-3" required>
                    <option value="">-- Sélectionnez un pays --</option>
                    <option value="FR" {{ (Auth::user()->country_code ?? '') === 'FR' ? 'selected' : '' }}>France</option>
                </select>
                <div class="invalid-feedback">Veuillez sélectionner un pays.</div>

                <h5>Méthode de remise</h5>
              
                <div class="mb-3">
                    <label for="delivery_mode">Mode de remise</label>
                    <select name="delivery_mode" id="delivery_mode" class="form-control" required>
                        <option value="">-- Choisissez un mode --</option>
                       {{--  
                        <option value="24R" {{ old('delivery_mode', '24R') == '24R' ? 'selected' : '' }}>Livraison en Point Relais</option>
                        <option value="HOM" {{ old('delivery_mode') == 'HOM' ? 'selected' : '' }}>Livraison à Domicile</option>
                        <option value="24X" {{ old('delivery_mode') == '24X' ? 'selected' : '' }}>Livraison en Locker (Mondial Relay)</option>
                       --}}
                        <option value="main_propre" {{ old('delivery_mode') == 'main_propre' ? 'selected' : '' }}>Remise en main propre</option>
                       <option value="24R">📦 Point Relais (bientôt)</option>
                       <option value="24X">📦 Locker Mondial Relay (bientôt)</option> 
                        <option value="HOM">📦 Livraison à Domicile (bientôt)</option>
                    </select>
                    <small class="text-muted">
    🚧 Les livraisons seront disponibles prochainement.
</small>
                    <div class="invalid-feedback">Veuillez sélectionner un mode de remise.</div>
                    <a href="#" class="handover-info-link ms-2 d-none" id="handover-info-link" data-bs-toggle="modal" data-bs-target="#handoverInfoModal" onclick="event.preventDefault();">
                        <i class="bi bi-info-circle"></i> Comment ça marche ?
                    </a>
                </div>

                {{-- CONTENEUR POUR LES POINTS RELAIS --}}
                <div id="relay-point-selection" class="mb-3" style="display: none;">
                    <label for="relay_point_id">Sélectionnez un point relais</label>
                    <select name="relay_point_id" id="relay_point_id" class="form-control" >
                        <option value="">Chargement des points relais...</option>
                    </select>
                    <div class="invalid-feedback">Veuillez sélectionner un point relais.</div>

                    {{-- CONTENEUR POUR LES HORAIRES --}}
                    <div id="relay-point-details" class="mt-2 p-2 bg-light border rounded" style="display: none;">
                        <h6 class="mb-1">Horaires d'ouverture :</h6>
                        <div id="opening-hours-content"></div>
                    </div>
                </div>

                <div id="card-element" class="form-control mb-3"></div>
                <div id="card-errors" role="alert" class="text-danger mb-3"></div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="accept-terms" name="accept_terms" required>
                    <label class="form-check-label" for="accept-terms">
                        J'accepte les <a href="{{ route('cgv') }}" target="_blank" class="fw-bold">conditions générales de vente</a> *
                    </label>
                    <div class="invalid-feedback" id="terms-error">
                        Vous devez accepter les conditions générales pour continuer
                    </div>
                </div>

            <button type="submit" id="submit-button" class="btn btn-primary btn-lg w-100" disabled>
    Payer {{ number_format($initialPaymentButtonAmount, 2, ',', ' ') }} €
</button>
            </form>

        </div>
    </div>
</div>
</div>
<script>
document.getElementById('delivery_mode').addEventListener('change', function () {
    const value = this.value;
    const infoLink = document.getElementById('handover-info-link');

    if (value === '24R' || value === '24X') {
        this.value = "";

        // afficher message stylé
        showToast("🚧 Mondial Relay sera disponible très bientôt !", "warning");

        // afficher le lien "comment ça marche"
        if (infoLink) infoLink.classList.remove('d-none');
    }
});
</script>
{{-- NOUVEAU MODAL POUR L'INFO REMISE EN MAIN PROPRE --}}
<div class="modal fade" id="handoverInfoModal" tabindex="-1" aria-labelledby="handoverInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header bg-primary text-white rounded-top-3">
                <h5 class="modal-title" id="handoverInfoModalLabel">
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
                    Toutes les transactions doivent être finalisées sur la plateforme pour garantir la sécurité du paiement.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Compris !</button>
            </div>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('{{ config('services.stripe.key') }}');
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const cardErrors = document.getElementById('card-errors');
    const acceptTermsCheckbox = document.getElementById('accept-terms');
    const handoverInfoLink = document.getElementById('handover-info-link');

    const shippingAddressInput = document.querySelector('input[name="shipping_address"]');
    const shippingPostalCodeInput = document.querySelector('input[name="shipping_postal_code"]');
    const shippingCityInput = document.querySelector('input[name="shipping_city"]');
    const shippingCountrySelect = document.getElementById('shipping_country');
    const deliveryModeSelect = document.getElementById('delivery_mode');
    const relayPointSelectionDiv = document.getElementById('relay-point-selection');
    const relayPointSelect = document.getElementById('relay_point_id');
    const relayPointDetailsDiv = document.getElementById('relay-point-details');
    const openingHoursContent = document.getElementById('opening-hours-content');

    let debounceTimer;
    let allRelayPointsDetails = {};

    function displayValidationError(inputElement, message) {
        inputElement.classList.add('is-invalid');
        const feedbackDiv = inputElement.nextElementSibling;
        if (feedbackDiv && feedbackDiv.classList.contains('invalid-feedback')) {
            feedbackDiv.textContent = message;
            feedbackDiv.style.display = 'block';
        }
    }

    function hideValidationError(inputElement) {
        inputElement.classList.remove('is-invalid');
        const feedbackDiv = inputElement.nextElementSibling;
        if (feedbackDiv && feedbackDiv.classList.contains('invalid-feedback')) {
            feedbackDiv.style.display = 'none';
            feedbackDiv.textContent = '';
        }
    }

    function toggleSubmitButton() {
        const isAddressComplete =
            shippingAddressInput.value.trim() !== '' &&
            shippingPostalCodeInput.value.trim() !== '' &&
            shippingCityInput.value.trim() !== '' &&
            shippingCountrySelect.value.trim() !== '';

        const selectedMode = deliveryModeSelect.value;
        const isDeliveryModeSelected = selectedMode !== '';
        const isTermsAccepted = acceptTermsCheckbox.checked;

        let isDeliveryOptionMet = false;

        if (selectedMode === 'main_propre' || selectedMode === 'HOM') {
            isDeliveryOptionMet = true;
        } else if (['24R', '24X'].includes(selectedMode)) {
            isDeliveryOptionMet = relayPointSelect.value.trim() !== '';
        }

        submitButton.disabled = !(isAddressComplete && isDeliveryModeSelected && isTermsAccepted && isDeliveryOptionMet);
    }

    function resetShippingDisplay() {
        document.getElementById('shipping-fee').textContent = '—';
        document.getElementById('total-amount').textContent = '—';
        submitButton.textContent = `Payer {{ number_format($initialPaymentButtonAmount, 2, ',', ' ') }} €`;
        document.querySelector('input[name="amount"]').value = {{ round($initialPaymentButtonAmount * 100) }};

        const selectedMode = deliveryModeSelect.value;
        if (!['24R', '24X'].includes(selectedMode)) {
            relayPointSelect.innerHTML = '<option value="">Chargement des points relais...</option>';
            relayPointSelectionDiv.style.display = 'none';
            relayPointDetailsDiv.style.display = 'none';
            openingHoursContent.innerHTML = '';
        }
    }

    async function fetchShippingCostsAndRelayPoints() {
        const articleId = document.querySelector('input[name="article_id"]').value;
        const offerIdElement = document.querySelector('input[name="offer_id"]');
        const offerId = offerIdElement ? offerIdElement.value : null;

        const shippingAddress = shippingAddressInput.value.trim();
        const shippingPostalCode = shippingPostalCodeInput.value.trim();
        const shippingCity = shippingCityInput.value.trim();
        const shippingCountry = shippingCountrySelect.value;
        const deliveryMode = deliveryModeSelect.value;
        const currentRelayPointId = relayPointSelect.value;

        if (!shippingAddress) displayValidationError(shippingAddressInput, 'Veuillez entrer une adresse.'); else hideValidationError(shippingAddressInput);
        if (!shippingPostalCode) displayValidationError(shippingPostalCodeInput, 'Veuillez entrer un code postal.'); else hideValidationError(shippingPostalCodeInput);
        if (!shippingCity) displayValidationError(shippingCityInput, 'Veuillez entrer une ville.'); else hideValidationError(shippingCityInput);
        if (!shippingCountry) displayValidationError(shippingCountrySelect, 'Veuillez sélectionner un pays.'); else hideValidationError(shippingCountrySelect);
        if (!deliveryMode) displayValidationError(deliveryModeSelect, 'Veuillez sélectionner un mode de remise.'); else hideValidationError(deliveryModeSelect);

        if (!shippingAddress || !shippingPostalCode || !shippingCity || !shippingCountry || !deliveryMode) {
            resetShippingDisplay();
            toggleSubmitButton();
            return;
        }

        if (shippingCountry !== 'FR') {
            resetShippingDisplay();
            relayPointSelect.innerHTML = '<option value="">Non disponible pour ce pays</option>';
            relayPointSelectionDiv.style.display = 'none';
            relayPointDetailsDiv.style.display = 'none';
            toggleSubmitButton();
            return;
        }

        if (deliveryMode === 'main_propre') {
            relayPointSelectionDiv.style.display = 'none';
            relayPointSelect.required = false;
            relayPointSelect.value = '';
            hideValidationError(relayPointSelect);
            handoverInfoLink.classList.remove('d-none');
        } else if (['24R', '24X'].includes(deliveryMode)) {
            handoverInfoLink.classList.add('d-none');
            relayPointSelectionDiv.style.display = 'block';
            relayPointSelect.required = true;

            try {
                const relayPointsResponse = await fetch('{{ route('shipping.relay-points') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        shipping_postal_code: shippingPostalCode,
                        shipping_country: shippingCountry,
                        article_id: articleId,
                        delivery_mode: deliveryMode
                    })
                });

                const relayPointsData = await relayPointsResponse.json();

                if (relayPointsData.success) {
                    allRelayPointsDetails = {};
                    relayPointSelect.innerHTML = '<option value="">Sélectionner un point relais</option>';

                    if (relayPointsData.relay_points.length > 0) {
                        relayPointsData.relay_points.forEach(point => {
                            allRelayPointsDetails[point.number] = point;

                            const option = document.createElement('option');
                            option.value = point.number;
                            option.textContent = `${point.name} - ${point.address}, ${point.postalCode} ${point.city} (${(point.distance / 1000).toFixed(1)} km)`;

                            if (point.number === currentRelayPointId) {
                                option.selected = true;
                            }

                            relayPointSelect.appendChild(option);
                        });

                        if (relayPointSelect.value) {
                            displayRelayPointDetails(relayPointSelect.value);
                            hideValidationError(relayPointSelect);
                        } else {
                            relayPointDetailsDiv.style.display = 'none';
                            openingHoursContent.innerHTML = '';
                            displayValidationError(relayPointSelect, 'Veuillez sélectionner un point relais.');
                        }
                    } else {
                        relayPointSelect.innerHTML = '<option value="">Aucun point relais trouvé.</option>';
                        relayPointDetailsDiv.style.display = 'none';
                        openingHoursContent.innerHTML = '';
                        displayValidationError(relayPointSelect, 'Aucun point relais disponible pour cette adresse.');
                    }
                } else {
                    relayPointSelect.innerHTML = '<option value="">Erreur de chargement des points relais</option>';
                    relayPointDetailsDiv.style.display = 'none';
                    openingHoursContent.innerHTML = '';
                    displayValidationError(relayPointSelect, relayPointsData.error || 'Erreur de chargement des points relais.');
                    toggleSubmitButton();
                    return;
                }
            } catch (error) {
                relayPointSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                relayPointDetailsDiv.style.display = 'none';
                openingHoursContent.innerHTML = '';
                displayValidationError(relayPointSelect, 'Erreur technique lors du chargement des points relais.');
                toggleSubmitButton();
                return;
            }
        } else if (deliveryMode === 'HOM') {
            handoverInfoLink.classList.add('d-none');
            relayPointSelectionDiv.style.display = 'none';
            relayPointSelect.required = false;
            relayPointSelect.value = '';
            hideValidationError(relayPointSelect);
        }

        if (['24R', '24X'].includes(deliveryMode) && !relayPointSelect.value) {
            document.getElementById('shipping-fee').textContent = 'Sélectionnez un point';
            document.getElementById('total-amount').textContent = '—';
            toggleSubmitButton();
            return;
        }

        try {
            const requestBody = {
                article_id: articleId,
                offer_id: offerId,
                shipping_address: shippingAddress,
                shipping_postal_code: shippingPostalCode,
                shipping_city: shippingCity,
                shipping_country: shippingCountry,
                shipping_method: deliveryMode === 'main_propre' ? 'main_propre' : 'mondial_relay',
                delivery_mode: deliveryMode,
                relay_point_id: relayPointSelect.value
            };

            const response = await fetch('{{ route('shipping.calculate-cost') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(requestBody)
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('service-fee').textContent = `${data.service_fee.toFixed(2).replace('.', ',')} €`;
                document.getElementById('shipping-fee').textContent = `${data.shipping_price.toFixed(2).replace('.', ',')} €`;
                document.getElementById('total-amount').textContent = `${data.total_amount.toFixed(2).replace('.', ',')} €`;
                submitButton.textContent = `Payer ${data.total_amount.toFixed(2).replace('.', ',')} €`;
                document.querySelector('input[name="amount"]').value = Math.round(data.total_amount * 100);
            } else {
                alert('Erreur lors du calcul des frais de port: ' + (data.error || 'Veuillez vérifier votre adresse.'));
                resetShippingDisplay();
            }
        } catch (error) {
            alert('Erreur technique lors du calcul des frais de port. Veuillez réessayer.');
            resetShippingDisplay();
        } finally {
            toggleSubmitButton();
        }
    }

    function displayRelayPointDetails(relayPointId) {
        const point = allRelayPointsDetails[relayPointId];

        if (!point || !point.openingHours) {
            relayPointDetailsDiv.style.display = 'none';
            openingHoursContent.innerHTML = '';
            return;
        }

        const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        const daysFr = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        let html = '';

        days.forEach((day, index) => {
            const hours = point.openingHours[day];
            const dayName = daysFr[index];

            if (Array.isArray(hours) && hours.length > 0) {
                const hoursString = hours.map(h => `${h.open} - ${h.close}`).join(' et ');
                html += `<p class="mb-0"><strong>${dayName} :</strong> ${hoursString}</p>`;
            } else if (hours && hours.open && hours.close) {
                html += `<p class="mb-0"><strong>${dayName} :</strong> ${hours.open} - ${hours.close}</p>`;
            } else {
                html += `<p class="mb-0"><strong>${dayName} :</strong> Fermé</p>`;
            }
        });

        openingHoursContent.innerHTML = html || '<p class="text-warning mb-0">Horaires non disponibles.</p>';
        relayPointDetailsDiv.style.display = 'block';
    }

    [shippingAddressInput, shippingPostalCodeInput, shippingCityInput, shippingCountrySelect].forEach(input => {
        input.addEventListener('input', () => {
            hideValidationError(input);
            clearTimeout(debounceTimer);

            if (input === shippingCountrySelect && input.value !== 'FR') {
                deliveryModeSelect.value = '';
            }

            debounceTimer = setTimeout(fetchShippingCostsAndRelayPoints, 1000);
            resetShippingDisplay();
            toggleSubmitButton();
        });
    });

    deliveryModeSelect.addEventListener('change', () => {
        hideValidationError(deliveryModeSelect);
        const selectedMode = deliveryModeSelect.value;
        const requiresRelayPoint = ['24R', '24X'].includes(selectedMode);

        if (selectedMode === 'main_propre') {
            handoverInfoLink.classList.remove('d-none');
        } else {
            handoverInfoLink.classList.add('d-none');
        }

        if (requiresRelayPoint) {
            relayPointSelectionDiv.style.display = 'block';
            relayPointSelect.required = true;
            if (!relayPointSelect.value) {
                displayValidationError(relayPointSelect, 'Veuillez sélectionner un point relais.');
            }
        } else {
            relayPointSelectionDiv.style.display = 'none';
            relayPointSelect.required = false;
            relayPointSelect.value = '';
            hideValidationError(relayPointSelect);
            relayPointDetailsDiv.style.display = 'none';
            openingHoursContent.innerHTML = '';
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchShippingCostsAndRelayPoints, 500);
        resetShippingDisplay();
        toggleSubmitButton();
    });

    relayPointSelect.addEventListener('change', () => {
        hideValidationError(relayPointSelect);
        displayRelayPointDetails(relayPointSelect.value);
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchShippingCostsAndRelayPoints, 500);
        toggleSubmitButton();
    });

    acceptTermsCheckbox.addEventListener('change', () => {
        if (acceptTermsCheckbox.checked) {
            document.getElementById('terms-error').style.display = 'none';
        }
        toggleSubmitButton();
    });

    toggleSubmitButton();
    fetchShippingCostsAndRelayPoints();

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        submitButton.disabled = true;
        cardErrors.textContent = '';

        let formIsValid = true;

        if (!shippingAddressInput.value.trim()) { displayValidationError(shippingAddressInput, 'Veuillez entrer une adresse.'); formIsValid = false; } else { hideValidationError(shippingAddressInput); }
        if (!shippingPostalCodeInput.value.trim()) { displayValidationError(shippingPostalCodeInput, 'Veuillez entrer un code postal.'); formIsValid = false; } else { hideValidationError(shippingPostalCodeInput); }
        if (!shippingCityInput.value.trim()) { displayValidationError(shippingCityInput, 'Veuillez entrer une ville.'); formIsValid = false; } else { hideValidationError(shippingCityInput); }
        if (!shippingCountrySelect.value.trim()) { displayValidationError(shippingCountrySelect, 'Veuillez sélectionner un pays.'); formIsValid = false; } else { hideValidationError(shippingCountrySelect); }
        if (!deliveryModeSelect.value.trim()) { displayValidationError(deliveryModeSelect, 'Veuillez sélectionner un mode de remise.'); formIsValid = false; } else { hideValidationError(deliveryModeSelect); }

        const selectedMode = deliveryModeSelect.value;
        if (['24R', '24X'].includes(selectedMode) && !relayPointSelect.value.trim()) {
            displayValidationError(relayPointSelect, 'Veuillez sélectionner un point relais.');
            formIsValid = false;
        } else if (!['24R', '24X'].includes(selectedMode)) {
            hideValidationError(relayPointSelect);
        }

        if (!acceptTermsCheckbox.checked) {
            document.getElementById('terms-error').style.display = 'block';
            formIsValid = false;
        } else {
            document.getElementById('terms-error').style.display = 'none';
        }

        if (!formIsValid) {
            submitButton.disabled = false;
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const { paymentMethod, error } = await stripe.createPaymentMethod({
    type: 'card',
    card: card,
    billing_details: {}
});

if (error) {
    cardErrors.textContent = error.message;
    submitButton.disabled = false;
    return;
}

const formData = new FormData(form);
formData.append('payment_method_id', paymentMethod.id);

const jsonData = {};
formData.forEach((value, key) => {
    jsonData[key] = value;
});

try {
    const response = await fetch('{{ route('payment.process') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(jsonData)
    });

    const data = await response.json();

    if (!data.success) {
        cardErrors.textContent = data.error || 'Erreur lors du traitement du paiement.';
        submitButton.disabled = false;
        return;
    }

    const result = await stripe.confirmCardPayment(data.client_secret, {
        payment_method: paymentMethod.id
    });

    if (result.error) {
        cardErrors.textContent = result.error.message;
        submitButton.disabled = false;
        return;
    }

    if (result.paymentIntent) {
        window.location.href =
            data.redirect_url
            + '?payment_intent=' + encodeURIComponent(result.paymentIntent.id)
            + '&payment_intent_client_secret=' + encodeURIComponent(result.paymentIntent.client_secret)
            + '&redirect_status=' + encodeURIComponent(result.paymentIntent.status);
        return;
    }

    cardErrors.textContent = 'Confirmation Stripe inattendue.';
    submitButton.disabled = false;

} catch (error) {
    console.error('Erreur inattendue lors du paiement:', error);
    cardErrors.textContent = 'Erreur serveur. Veuillez réessayer.';
    submitButton.disabled = false;
}
    });

    card.on('change', function(event) {
        if (event.error) {
            cardErrors.textContent = event.error.message;
        } else {
            cardErrors.textContent = '';
        }
        toggleSubmitButton();
    });

    if (shippingAddressInput.value && shippingPostalCodeInput.value && shippingCityInput.value && shippingCountrySelect.value) {
        fetchShippingCostsAndRelayPoints();
    }

    if (deliveryModeSelect.value === 'main_propre') {
        handoverInfoLink.classList.remove('d-none');
    }
</script>
@endpush
@endsection