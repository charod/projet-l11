@extends('layouts.app2')

@section('content')
<style>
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
    display: none;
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

<!-- Bloc de paiement -->
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Payer pour l'article</div>
                <div class="card-body">

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Montant à payer -->
                    <div class="mb-3">
                        <p>Prix de l’article : <strong>{{ number_format($amount, 2, ',', ' ') }} €</strong></p>
                     <p>
    Frais de service : <strong id="service-fee">—</strong>
    <button type="button" class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#serviceFeeModal">
        <i class="bi bi-info-circle"></i> 
    </button>
</p>

<!-- Modal -->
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
                        <div id="service-fee-details" class="d-none mb-2 text-muted">
                            Ces frais couvrent les coûts liés au traitement sécurisé du paiement, à la protection de l’acheteur et au support client.
                        </div>
                        <p>Frais de livraison : <strong id="shipping-fee">—</strong></p>
                        <hr>
                        <p class="h5">Montant total : <strong id="total-amount">—</strong></p>
                    </div>

                    @if (!empty($offer))
                        <p class="text-center text-muted">(Offre acceptée #{{ $offer->id }} pour "{{ $offer->article->name }}")</p>
                    @else
                        <p class="text-center text-muted">(Achat direct pour "{{ $article->name ?? 'cet article' }}")</p>
                    @endif

                    <form id="payment-form">
                        @csrf

                        <!-- Champs cachés -->
                        <input type="hidden" name="article_id" value="{{ $article->id ?? ($offer->article->id ?? '') }}">
                        @if (!empty($offer))
                            <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                        @endif

                        <!-- Adresse de livraison -->
                        <h5>Adresse de livraison</h5>
                        <input type="text" name="shipping_address" class="form-control mb-2" required placeholder="Adresse complète">
                        <input type="text" name="shipping_postal_code" class="form-control mb-2" required placeholder="Code postal">
                        <input type="text" name="shipping_city" class="form-control mb-2" required placeholder="Ville">

                        <label for="shipping_country">Pays</label>
                        <select name="shipping_country" id="shipping_country" class="form-control mb-3" required>
                            <option value="">-- Sélectionnez un pays --</option>
                            <option value="FR">France</option>
                            <option value="BE">Belgique</option>
                            <option value="LU">Luxembourg</option>
                            <option value="DE">Allemagne</option>
                            <option value="ES">Espagne</option>
                            <option value="IT">Italie</option>
                            <option value="GB">Royaume-Uni</option>
                            <option value="US">États-Unis</option>
                        </select>

                        <!-- Méthode de livraison -->
                        <h5>Méthode de livraison</h5>
                        <select name="shipping_method" id="shipping_method" class="form-control mb-3" required>
                            <option value="" data-price="0">-- Sélectionner --</option>
                            <option value="standard" data-price="500">Standard - 5,00 €</option>
                            <option value="express" data-price="1000">Express - 10,00 €</option>
                        </select>

                        <!-- Carte -->
                        <div id="card-element" class="form-control mb-3"></div>
                        <div id="card-errors" role="alert" class="text-danger mb-3"></div>

                        <!-- Conditions d'utilisation -->
                      <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="accept-terms" name="accept_terms" required>
    <label class="form-check-label" for="accept-terms">
        J'accepte les <a href="{{ route('cgv') }}" target="_blank" class="fw-bold">conditions générales de vente</a> *
    </label>
    <div class="invalid-feedback" id="terms-error">
        Vous devez accepter les conditions générales pour continuer
    </div>
</div>

                      
                        <!-- Bouton -->
                        <button type="submit" id="submit-button" class="btn btn-primary btn-lg w-100">
                            Payer {{ number_format($amount, 2, ',', ' ') }} €
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script src="https://js.stripe.com/v3/"></script>
<script>
const stripe = Stripe('{{ config('services.stripe.key') }}');
const elements = stripe.elements();
const card = elements.create('card', {
    style: {
        base: {
            iconColor: '#666EE8',
            color: '#313259',
            fontWeight: '300',
            fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            fontSize: '18px',
            '::placeholder': { color: '#CFD7E0' },
        },
    }
});
card.mount('#card-element');

const form = document.getElementById('payment-form');
const cardErrors = document.getElementById('card-errors');
const submitButton = document.getElementById('submit-button');
const shippingSelect = document.getElementById('shipping_method');
const countrySelect = document.getElementById('shipping_country');

const baseAmount = {{ intval($amount * 100) }};
const articleId = {{ $article->id ?? ($offer->article->id ?? 'null') }};
const offerId = {{ $offer->id ?? 'null' }};

// Calcule les frais de service en centimes en fonction du prix de l'article en euros
function calculateServiceFee(articlePriceEuros) {
    if (articlePriceEuros < 5) return 60;
    if (articlePriceEuros < 10) return 90;
    if (articlePriceEuros < 20) return 120;
    if (articlePriceEuros < 50) return 150;
    if (articlePriceEuros < 100) return 200;
    if (articlePriceEuros < 200) return 300;
    if (articlePriceEuros < 500) return 400;
    return 500;
}

// Met à jour l'affichage des frais et du montant total
function updateTotalDisplay() {
    const shippingPrice = parseInt(shippingSelect.options[shippingSelect.selectedIndex].dataset.price || 0);
    const articlePriceEuros = baseAmount / 100;
    const serviceFee = calculateServiceFee(articlePriceEuros);

    const total = (baseAmount + shippingPrice + serviceFee) / 100;

    document.getElementById('shipping-fee').textContent = (shippingPrice / 100).toFixed(2).replace('.', ',') + ' €';
    document.getElementById('service-fee').textContent = (serviceFee / 100).toFixed(2).replace('.', ',') + ' €';
    document.getElementById('total-amount').textContent = total.toFixed(2).replace('.', ',') + ' €';
    submitButton.textContent = 'Payer ' + total.toFixed(2).replace('.', ',') + ' €';
}

shippingSelect.addEventListener('change', updateTotalDisplay);

// Initialisation de l'affichage au chargement de la page
updateTotalDisplay();

form.addEventListener('submit', async function(event) {
    event.preventDefault();

    submitButton.disabled = true;
    submitButton.textContent = 'Traitement du paiement...';
    cardErrors.textContent = '';

    // Validation du pays
    const countryCode = countrySelect.value;
    if (!countryCode) {
        cardErrors.textContent = 'Veuillez sélectionner un pays de livraison';
        submitButton.disabled = false;
        updateTotalDisplay();
        return;
    }

    const shippingPrice = parseInt(shippingSelect.options[shippingSelect.selectedIndex].dataset.price || 0);
    const serviceFee = calculateServiceFee(baseAmount / 100);
    const finalAmount = baseAmount + shippingPrice + serviceFee;

    const { paymentMethod, error: paymentMethodError } = await stripe.createPaymentMethod({
        type: 'card',
        card: card,
        billing_details: {
            address: {
                country: countryCode
            }
        }
    });

    if (paymentMethodError) {
        cardErrors.textContent = paymentMethodError.message;
        submitButton.disabled = false;
        updateTotalDisplay();
        return;
    }

    const requestBody = {
        _token: '{{ csrf_token() }}',
        amount: finalAmount,
        article_id: articleId,
        payment_method_id: paymentMethod.id,
        shipping_address: document.querySelector('[name="shipping_address"]').value,
        shipping_postal_code: document.querySelector('[name="shipping_postal_code"]').value,
        shipping_city: document.querySelector('[name="shipping_city"]').value,
        shipping_country: countryCode,
        shipping_method: shippingSelect.value,
    };

    if (offerId !== null && offerId !== 'null') {
        requestBody.offer_id = offerId;
    }

    try {
        const response = await fetch('{{ route('payment.process') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify(requestBody),
        });

        const data = await response.json();

        if (data.success) {
            const { paymentIntent, error: confirmError } = await stripe.confirmCardPayment(data.client_secret, {
                payment_method: paymentMethod.id,
            });

            if (confirmError) {
                cardErrors.textContent = confirmError.message;
                submitButton.disabled = false;
                updateTotalDisplay();
            } else if (paymentIntent.status === 'succeeded' || paymentIntent.status === 'requires_action') {
                window.location.href = '{{ route('payment.confirm') }}?payment_intent=' + paymentIntent.id + '&payment_intent_client_secret=' + data.client_secret + '&redirect_status=' + paymentIntent.status;
            } else {
                cardErrors.textContent = "Paiement en attente ou statut inattendu.";
                submitButton.disabled = false;
                updateTotalDisplay();
            }
        } else {
            cardErrors.textContent = data.error || 'Erreur serveur.';
            submitButton.disabled = false;
            updateTotalDisplay();
        }
    } catch (error) {
        cardErrors.textContent = 'Erreur de connexion. Veuillez réessayer.';
        submitButton.disabled = false;
        updateTotalDisplay();
        console.error('Erreur:', error);
    }
});
function toggleServiceFeeDetails() {
    // Votre logique pour afficher/masquer les détails
    console.log("Fonction de détails des frais appelée");
    // Vous pourriez utiliser un modal, un tooltip ou afficher/masquer un élément caché
}

    function toggleTerms(event) {
        event.preventDefault();
        const box = document.getElementById('site-terms');
        box.classList.toggle('d-none');
    }

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('payment-form');
    const termsCheckbox = document.getElementById('accept-terms');
    const termsError = document.getElementById('terms-error');
    
    // Validation avant soumission
    form.addEventListener('submit', function(e) {
        if (!termsCheckbox.checked) {
            e.preventDefault();
            
            // Affichage de l'erreur
            termsCheckbox.classList.add('is-invalid');
            termsError.style.display = 'block';
            
            // Scroll vers l'erreur
            termsCheckbox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Animation pour attirer l'attention
            termsCheckbox.focus();
            let attempts = 0;
            const shakeInterval = setInterval(() => {
                termsError.style.transform = `translateX(${attempts % 2 === 0 ? '5px' : '-5px'})`;
                attempts++;
                if (attempts > 6) {
                    clearInterval(shakeInterval);
                    termsError.style.transform = '';
                }
            }, 50);
        }
    });
    
    // Réinitialiser l'erreur quand on coche
    termsCheckbox.addEventListener('change', function() {
        if (this.checked) {
            this.classList.remove('is-invalid');
            termsError.style.display = 'none';
        }
    });
    
    // Option: Ouvrir les CGV dans un modal si on clique sur le lien
    document.querySelector('a[href="{{ route('cgv') }}"]').addEventListener('click', function(e) {
        if (!termsCheckbox.checked) {
            e.preventDefault();
            // Ici vous pourriez ouvrir un modal avec les CGV
            alert("Veuillez lire attentivement nos conditions générales avant de continuer");
            window.open(this.href, '_blank');
        }
    });
});
</script>
@endpush