

<?php $__env->startSection('content'); ?>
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

            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <p>Prix de l’article : <strong><?php echo e(number_format($amount, 2, ',', ' ')); ?> €</strong></p>
                <p>
                    Frais de service : <strong id="service-fee"><?php echo e(number_format($serviceFee, 2, ',', ' ')); ?> €</strong>
                    <button type="button" class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#serviceFeeModal">
                        <i class="bi bi-info-circle"></i>
                    </button>
                </p>

                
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
                

                <p>Frais de livraison : <strong id="shipping-fee">—</strong></p>
                <hr>
                <p class="h5">Montant total : <strong id="total-amount"><?php echo e(number_format($initialPaymentButtonAmount, 2, ',', ' ')); ?> €</strong></p> </div>

            <?php if(!empty($offer)): ?>
                <p class="text-center text-muted">(Offre acceptée #<?php echo e($offer->id ?? ''); ?> pour "<?php echo e($offer->article->name ?? ''); ?>")</p>
            <?php else: ?>
                <p class="text-center text-muted">(Achat direct pour "<?php echo e($article->name ?? 'cet article'); ?>")</p>
            <?php endif; ?>
            <?php if(!empty($article->package_size_profile)): ?>
                <p class="text-center text-muted">Taille de colis estimée par le vendeur : <strong><?php echo e(config("shipping.package_profiles.{$article->package_size_profile}.label") ?? 'Non définie'); ?></strong></p>
            <?php else: ?>
                <p class="text-center text-warning">Le vendeur n'a pas défini la taille de colis pour cet article. Les frais de port peuvent être inexacts.</p>
            <?php endif; ?>

            <form id="payment-form">
                <?php echo csrf_field(); ?>

                <input type="hidden" name="article_id" value="<?php echo e($article->id ?? ''); ?>">
                <?php if(!empty($offer)): ?>
                    <input type="hidden" name="offer_id" value="<?php echo e($offer->id); ?>">
                <?php endif; ?>
                
                
                <input type="hidden" name="base_amount_override" value="<?php echo e($amount); ?>">
                <input type="hidden" name="service_fee_override" value="<?php echo e($serviceFee); ?>">
                
                
                <input type="hidden" name="amount" value="<?php echo e(round($initialPaymentButtonAmount * 100)); ?>">

                <h5>Adresse de livraison</h5>
                <input type="text" name="shipping_address" id="shipping_address" class="form-control mb-2" required placeholder="Adresse complète" value="<?php echo e(Auth::user()->address1 ?? ''); ?>">
                <div class="invalid-feedback">Veuillez entrer une adresse de livraison.</div>
                <input type="text" name="shipping_postal_code" id="shipping_postal_code" class="form-control mb-2" required placeholder="Code postal" value="<?php echo e(Auth::user()->postal_code ?? ''); ?>">
                <div class="invalid-feedback">Veuillez entrer un code postal.</div>
                <input type="text" name="shipping_city" id="shipping_city" class="form-control mb-2" required placeholder="Ville" value="<?php echo e(Auth::user()->city_name ?? ''); ?>">
                <div class="invalid-feedback">Veuillez entrer une ville.</div>

                <label for="shipping_country">Pays</label>
                <select name="shipping_country" id="shipping_country" class="form-control mb-3" required>
                    <option value="">-- Sélectionnez un pays --</option>
                    <option value="FR" <?php echo e((Auth::user()->country_code ?? '') === 'FR' ? 'selected' : ''); ?>>France</option>
                </select>
                <div class="invalid-feedback">Veuillez sélectionner un pays.</div>

                <h5>Méthode de remise</h5>
              
                <div class="mb-3">
                    <label for="delivery_mode">Mode de remise</label>
                    <select name="delivery_mode" id="delivery_mode" class="form-control" required>
                        <option value="">-- Choisissez un mode --</option>
                        <option value="24R" <?php echo e(old('delivery_mode', '24R') == '24R' ? 'selected' : ''); ?>>Livraison en Point Relais</option>
                        <option value="HOM" <?php echo e(old('delivery_mode') == 'HOM' ? 'selected' : ''); ?>>Livraison à Domicile</option>
                        <option value="24X" <?php echo e(old('delivery_mode') == '24X' ? 'selected' : ''); ?>>Livraison en Locker (Mondial Relay)</option>
                        <option value="main_propre" <?php echo e(old('delivery_mode') == 'main_propre' ? 'selected' : ''); ?>>Remise en main propre</option>
                    </select>
                    <div class="invalid-feedback">Veuillez sélectionner un mode de remise.</div>
                    <a href="#" class="handover-info-link ms-2 d-none" id="handover-info-link" data-bs-toggle="modal" data-bs-target="#handoverInfoModal" onclick="event.preventDefault();">
                        <i class="bi bi-info-circle"></i> Comment ça marche ?
                    </a>
                </div>

                
                <div id="relay-point-selection" class="mb-3" style="display: none;">
                    <label for="relay_point_id">Sélectionnez un point relais</label>
                    <select name="relay_point_id" id="relay_point_id" class="form-control" >
                        <option value="">Chargement des points relais...</option>
                    </select>
                    <div class="invalid-feedback">Veuillez sélectionner un point relais.</div>

                    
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
                        J'accepte les <a href="<?php echo e(route('cgv')); ?>" target="_blank" class="fw-bold">conditions générales de vente</a> *
                    </label>
                    <div class="invalid-feedback" id="terms-error">
                        Vous devez accepter les conditions générales pour continuer
                    </div>
                </div>

            <button type="submit" id="submit-button" class="btn btn-primary btn-lg w-100" disabled>
    Payer <?php echo e(number_format($initialPaymentButtonAmount, 2, ',', ' ')); ?> €
</button>
            </form>

        </div>
    </div>
</div>
</div>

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

<?php $__env->startPush('scripts'); ?>
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('<?php echo e(config('services.stripe.key')); ?>');
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const cardErrors = document.getElementById('card-errors');
    const acceptTermsCheckbox = document.getElementById('accept-terms');
    const handoverInfoLink = document.getElementById('handover-info-link'); // Initialisation du lien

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

    // Fonction pour afficher un message d'erreur et marquer le champ
    function displayValidationError(inputElement, message) {
        inputElement.classList.add('is-invalid');
        const feedbackDiv = inputElement.nextElementSibling;
        if (feedbackDiv && feedbackDiv.classList.contains('invalid-feedback')) {
            feedbackDiv.textContent = message;
            feedbackDiv.style.display = 'block';
        }
    }

    // Fonction pour masquer l'erreur et démarquer le champ
    function hideValidationError(inputElement) {
        inputElement.classList.remove('is-invalid');
        const feedbackDiv = inputElement.nextElementSibling;
        if (feedbackDiv && feedbackDiv.classList.contains('invalid-feedback')) {
            feedbackDiv.style.display = 'none';
            feedbackDiv.textContent = ''; // Vider le texte pour être sûr
        }
    }

    // Fonction pour activer/désactiver le bouton de paiement
    function toggleSubmitButton() {
        const isAddressComplete = shippingAddressInput.value.trim() !== '' &&
                                 shippingPostalCodeInput.value.trim() !== '' &&
                                 shippingCityInput.value.trim() !== '' &&
                                 shippingCountrySelect.value.trim() !== '';
        const selectedMode = deliveryModeSelect.value;
        const isDeliveryModeSelected = selectedMode !== '';
        const isTermsAccepted = acceptTermsCheckbox.checked;

        let isDeliveryOptionMet = false;

        if (selectedMode === 'main_propre' || selectedMode === 'HOM') {
            isDeliveryOptionMet = true; // Pas besoin de point relais
        } else if (['24R', '24X'].includes(selectedMode)) {
            isDeliveryOptionMet = relayPointSelect.value.trim() !== ''; // Point relais requis
        }
        
        submitButton.disabled = !(isAddressComplete && isDeliveryModeSelected && isTermsAccepted && isDeliveryOptionMet);
    }

    // Fonction pour réinitialiser l'affichage des frais de port et total
    function resetShippingDisplay() {
        document.getElementById('shipping-fee').textContent = '—';
        document.getElementById('total-amount').textContent = '—';
        submitButton.textContent = `Payer <?php echo e(number_format($initialPaymentButtonAmount, 2, ',', ' ')); ?> €`; // Revenir au montant initial
        document.querySelector('input[name="amount"]').value = <?php echo e(round($initialPaymentButtonAmount * 100)); ?>;
        
        // Cacher et vider les points relais s'ils ne sont pas requis par le mode
        const selectedMode = deliveryModeSelect.value;
        if (!['24R', '24X'].includes(selectedMode)) {
            relayPointSelect.innerHTML = '<option value="">Chargement des points relais...</option>';
            relayPointSelectionDiv.style.display = 'none';
            relayPointDetailsDiv.style.display = 'none';
            openingHoursContent.innerHTML = '';
        }
    }

    // Fonction principale pour récupérer les frais et les points relais
   // ... (variables de portée globale existantes) ...

async function fetchShippingCostsAndRelayPoints() {
    const articleId = document.querySelector('input[name="article_id"]').value;
    const offerIdElement = document.querySelector('input[name="offer_id"]');
    // Récupération des montants précalculés
    const baseAmountOverride = document.querySelector('input[name="base_amount_override"]')?.value;
    const serviceFeeOverride = document.querySelector('input[name="service_fee_override"]')?.value;
    
    // Si l'offre est présente, on prend son ID, sinon null
    const offerId = offerIdElement ? offerIdElement.value : null;

    const shippingAddress = shippingAddressInput.value.trim();
    const shippingPostalCode = shippingPostalCodeInput.value.trim();
    const shippingCity = shippingCityInput.value.trim();
    const shippingCountry = shippingCountrySelect.value;
    const deliveryMode = deliveryModeSelect.value;
    const currentRelayPointId = relayPointSelect.value;

    // ... (Reste de la validation d'adresse et de pays - inchangé) ...

    if (!shippingAddress) displayValidationError(shippingAddressInput, 'Veuillez entrer une adresse.'); else hideValidationError(shippingAddressInput);
    if (!shippingPostalCode) displayValidationError(shippingPostalCodeInput, 'Veuillez entrer un code postal.'); else hideValidationError(shippingPostalCodeInput);
    if (!shippingCity) displayValidationError(shippingCityInput, 'Veuillez entrer une ville.'); else hideValidationError(shippingCityInput);
    if (!shippingCountry) displayValidationError(shippingCountrySelect, 'Veuillez sélectionner un pays.'); else hideValidationError(shippingCountrySelect);
    if (!deliveryMode) displayValidationError(deliveryModeSelect, 'Veuillez sélectionner un mode de remise.'); else hideValidationError(deliveryModeSelect);

    if (!shippingAddress || !shippingPostalCode || !shippingCity || !shippingCountry || !deliveryMode) {
        console.log("Adresse ou mode de remise incomplet.");
        resetShippingDisplay();
        toggleSubmitButton();
        return;
    }

    if (shippingCountry !== 'FR') {
        console.log("Livraison uniquement en France.");
        resetShippingDisplay();
        relayPointSelect.innerHTML = '<option value="">Non disponible pour ce pays</option>';
        relayPointSelectionDiv.style.display = 'none';
        relayPointDetailsDiv.style.display = 'none';
        toggleSubmitButton();
        return;
    }

    // --- GESTION DE LA REMISE EN MAIN PROPRE (Inchangé) ---
    if (deliveryMode === 'main_propre') {
        relayPointSelectionDiv.style.display = 'none';
        relayPointSelect.required = false;
        relayPointSelect.value = '';
        hideValidationError(relayPointSelect);
        handoverInfoLink.classList.remove('d-none');
    }
    // --- GESTION MONDIAL RELAY (Point Relais / Locker) ---
    else if (['24R', '24X'].includes(deliveryMode)) {
        handoverInfoLink.classList.add('d-none');
        relayPointSelectionDiv.style.display = 'block';
        relayPointSelect.required = true;
        
        try {
            // ... (Logique de récupération des points relais - Inchangée) ...
            const relayPointsResponse = await fetch('<?php echo e(route('shipping.relay-points')); ?>', {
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
                // ... (Logique de remplissage du sélecteur de points relais - Inchangée) ...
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
                console.error("Erreur lors de la récupération des points relais:", relayPointsData.error);
                displayValidationError(relayPointSelect, relayPointsData.error || 'Erreur de chargement des points relais.');
                toggleSubmitButton();
                return;
            }
        } catch (error) {
            console.error('Erreur inattendue lors du fetch des points relais:', error);
            relayPointSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            relayPointDetailsDiv.style.display = 'none';
            openingHoursContent.innerHTML = '';
            displayValidationError(relayPointSelect, 'Erreur technique lors du chargement des points relais.');
            toggleSubmitButton();
            return;
        }
    } 
    // --- GESTION DOMICILE (HOM) (Inchangé) ---
    else if (deliveryMode === 'HOM') {
        handoverInfoLink.classList.add('d-none');
        relayPointSelectionDiv.style.display = 'none';
        relayPointSelect.required = false;
        relayPointSelect.value = '';
        hideValidationError(relayPointSelect);
    }

    // --- Calcul des frais de port ---
    if (['24R', '24X'].includes(deliveryMode) && !relayPointSelect.value) {
        document.getElementById('shipping-fee').textContent = 'Sélectionnez un point';
        document.getElementById('total-amount').textContent = '—';
        toggleSubmitButton();
        return;
    }

    try {
        const requestBody = {
            article_id: articleId,
            offer_id: offerId, // Si un offer_id est présent (même s'il est null)
            
            // AJOUTS CLÉS : Les montants précalculés sont envoyés au backend
            base_amount_override: baseAmountOverride,
            service_fee_override: serviceFeeOverride,
            
            shipping_address: shippingAddress,
            shipping_postal_code: shippingPostalCode,
            shipping_city: shippingCity,
            shipping_country: shippingCountry,
            shipping_method: 'mondial_relay',
            delivery_mode: deliveryMode,
            relay_point_id: relayPointSelect.value
        };

        const response = await fetch('<?php echo e(route('shipping.calculate-cost')); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(requestBody) // Utilisation du nouveau corps de requête
        });
        const data = await response.json();

        if (data.success) {
            // Le backend renvoie maintenant des montants cohérents
            document.getElementById('service-fee').textContent = `${data.service_fee.toFixed(2).replace('.', ',')} €`;
            document.getElementById('shipping-fee').textContent = `${data.shipping_price.toFixed(2).replace('.', ',')} €`;
            document.getElementById('total-amount').textContent = `${data.total_amount.toFixed(2).replace('.', ',')} €`;
            submitButton.textContent = `Payer ${data.total_amount.toFixed(2).replace('.', ',')} €`;
            document.querySelector('input[name="amount"]').value = Math.round(data.total_amount * 100);
        } else {
            console.error("Erreur de calcul des frais de port:", data.error);
            alert('Erreur lors du calcul des frais de port: ' + (data.error || 'Veuillez vérifier votre adresse.')); 
            resetShippingDisplay();
        }
    } catch (error) {
        console.error('Erreur inattendue lors du fetch des frais de port:', error);
        alert('Erreur technique lors du calcul des frais de port. Veuillez réessayer.');
        resetShippingDisplay();
    } finally {
        toggleSubmitButton();
    }
}

    // Fonction pour afficher les détails du point relais (reste inchangée)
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

            // Gérer les cas où hours est un tableau d'objets ou un objet unique
            if (Array.isArray(hours) && hours.length > 0) {
                let hoursString = hours.map(h => `${h.open} - ${h.close}`).join(' et ');
                html += `<p class="mb-0"><strong>${dayName} :</strong> ${hoursString}</p>`;
            } else if (hours && hours.open && hours.close) { // Supposons toujours une seule plage open/close ici
                html += `<p class="mb-0"><strong>${dayName} :</strong> ${hours.open} - ${hours.close}</p>`;
            } else {
                html += `<p class="mb-0"><strong>${dayName} :</strong> Fermé</p>`;
            }
        });

        openingHoursContent.innerHTML = html || '<p class="text-warning mb-0">Horaires non disponibles.</p>';
        relayPointDetailsDiv.style.display = 'block';
    }


    // Événements pour les champs d'adresse et de pays
    [shippingAddressInput, shippingPostalCodeInput, shippingCityInput, shippingCountrySelect].forEach(input => {
        input.addEventListener('input', () => {
            hideValidationError(input); // Masquer l'erreur dès la saisie
            clearTimeout(debounceTimer);
            if (input === shippingCountrySelect && input.value === 'FR') {
                // Si la France est sélectionnée, on force un mode par défaut si rien n'est sélectionné
                if (!deliveryModeSelect.value || ['HOM', 'main_propre'].includes(deliveryModeSelect.value)) { // Éviter de changer si déjà HOM ou main_propre
                    // On ne change pas automatiquement pour 24R, l'utilisateur doit choisir.
                    // Si on veut un comportement par défaut : deliveryModeSelect.value = '24R';
                }
            } else if (input === shippingCountrySelect && input.value !== 'FR') {
                deliveryModeSelect.value = ''; // Réinitialiser le mode si le pays n'est pas la France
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

        // Gérer l'affichage du lien d'info
        if (selectedMode === 'main_propre') {
            handoverInfoLink.classList.remove('d-none');
        } else {
            handoverInfoLink.classList.add('d-none');
        }

        // Gérer l'affichage de la sélection du point relais
        if (requiresRelayPoint) {
            relayPointSelectionDiv.style.display = 'block';
            relayPointSelect.required = true;
            // On revalide le point relais ici car la visibilité a changé
            if (!relayPointSelect.value) {
                displayValidationError(relayPointSelect, 'Veuillez sélectionner un point relais.');
            }
        } else {
            relayPointSelectionDiv.style.display = 'none';
            relayPointSelect.required = false;
            relayPointSelect.value = ''; // Réinitialiser au cas où
            hideValidationError(relayPointSelect);
            relayPointDetailsDiv.style.display = 'none';
            openingHoursContent.innerHTML = '';
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchShippingCostsAndRelayPoints, 500); // Délai plus court
        resetShippingDisplay(); // Réinitialiser pour recalculer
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

    // Initialisation
    toggleSubmitButton();
    fetchShippingCostsAndRelayPoints();

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        submitButton.disabled = true;
        cardErrors.textContent = '';

        // Validation frontend avant d'appeler Stripe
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
            hideValidationError(relayPointSelect); // S'assurer que l'erreur est masquée si non applicable
        }


        if (!acceptTermsCheckbox.checked) {
            document.getElementById('terms-error').style.display = 'block';
            formIsValid = false;
        } else {
            document.getElementById('terms-error').style.display = 'none';
        }

        if (!formIsValid) {
            submitButton.disabled = false;
            // Optionnel : faire défiler la page vers la première erreur
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const { paymentMethod, error } = await stripe.createPaymentMethod({
            type: 'card',
            card: card,
            billing_details: {
                // Vous pouvez ajouter des détails de facturation ici si vous le souhaitez
            },
        });

        if (error) {
            cardErrors.textContent = error.message;
            submitButton.disabled = false;
        } else {
            const formData = new FormData(form);
            formData.append('payment_method_id', paymentMethod.id);
            // formData contient déjà 'delivery_mode' et 'relay_point_id' si présents

            // Convertir FormData en objet JSON pour le fetch
            const jsonData = {};
            formData.forEach((value, key) => {
                jsonData[key] = value;
            });

            try {
                const response = await fetch('<?php echo e(route('payment.process')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json', // IMPORTANT : Changer le Content-Type
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(jsonData) // Envoyer les données JSON
                });
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = data.redirect_url; // Redirection vers la page de confirmation ou de succès
                } else {
                    cardErrors.textContent = data.error || 'Erreur lors du traitement du paiement.';
                    submitButton.disabled = false;
                }
            } catch (error) {
                console.error('Erreur inattendue lors du paiement:', error);
                cardErrors.textContent = 'Erreur serveur. Veuillez réessayer.';
                submitButton.disabled = false;
            }
        }
    });

    // Empêcher l'envoi du formulaire par défaut si la touche Entrée est pressée dans les champs Stripe
    card.on('change', function(event) {
        if (event.complete) {
            // Le champ de carte est complet
        } else if (event.error) {
            cardErrors.textContent = event.error.message;
        } else {
            cardErrors.textContent = '';
        }
        toggleSubmitButton();
    });

    // Recharger la liste des points relais quand la page est chargée et que l'adresse est complète (au cas où elle soit pré-remplie)
    // Et initialiser le mode de livraison si déjà pré-rempli
    if (shippingAddressInput.value && shippingPostalCodeInput.value && shippingCityInput.value && shippingCountrySelect.value) {
        fetchShippingCostsAndRelayPoints();
    }
    // Assurer que le lien d'info de remise en main propre est visible si le mode est sélectionné au chargement
    if (deliveryModeSelect.value === 'main_propre') {
        handoverInfoLink.classList.remove('d-none');
    }

</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/payment/form.blade.php ENDPATH**/ ?>