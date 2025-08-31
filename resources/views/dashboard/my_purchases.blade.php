@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0 fw-bold text-dark">Mes achats</h1>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterDropdown">
                <li><a class="dropdown-item {{ !$currentStatus ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => '']) }}">Tous</a></li>
                @foreach([
                    \App\Enums\OrderStatus::PAID,
                    \App\Enums\OrderStatus::SHIPPED,
                    \App\Enums\OrderStatus::COMPLETED,
                    \App\Enums\OrderStatus::PROCESSING
                ] as $status)
                    <li>
                        <a class="dropdown-item {{ $currentStatus === $status->value ? 'active' : '' }}" 
                           href="{{ request()->fullUrlWithQuery(['status' => $status->value]) }}">
                            {{ $status->label() }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                <h3 class="text-muted">Aucune commande trouvée</h3>
                <p class="text-muted">Découvrez des articles exceptionnels dès maintenant.</p>
                <a href="{{ route('articles.index') }}" class="btn btn-primary mt-3">Voir les articles</a>
            </div>
        </div>
    @else
        <div class="accordion" id="ordersAccordion">
            @foreach ($orders as $order)
                <div class="card mb-3 shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white rounded-3 p-3" id="heading{{ $order->id }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <button class="btn btn-link text-decoration-none text-start p-0 w-100" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $order->id }}" aria-expanded="true" aria-controls="collapse{{ $order->id }}">
                                <div>
                                    <h5 class="mb-1 text-dark fw-bold">Commande #{{ $order->id }}</h5>
                                    <small class="text-muted">Passée le {{ $order->created_at->isoFormat('LL') }}</small>
                                </div>
                            </button>
                            <div>
                                <span class="badge bg-{{ $order->status->color() }} rounded-pill">{{ $order->status->label() }}</span>
                            </div>
                        </div>
                    </div>

                    <div id="collapse{{ $order->id }}" class="collapse show" aria-labelledby="heading{{ $order->id }}" data-bs-parent="#ordersAccordion">
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <thead>
                                        <tr>
                                            <th>Article</th>
                                            <th class="text-end">Prix unitaire</th>
                                            <th class="text-end">Quantité</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->items as $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($item->article && $item->article->photos->isNotEmpty())
                                                            <img src="{{ $item->article->photos->first()->url }}" 
                                                                class="rounded me-3 object-fit-cover" 
                                                                style="width: 80px; height: 80px;" 
                                                                alt="{{ $item->article->name }}">
                                                        @else
                                                            <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center" 
                                                                style="width: 80px; height: 80px;">
                                                                <i class="fas fa-image text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            @if($item->article)
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-box-open text-primary me-2"></i>
                                                                    <a href="{{ route('articles.show', $item->article) }}" 
                                                                        class="text-decoration-none fw-bold text-dark" 
                                                                        style="font-size: 1.1rem;">
                                                                        {{ $item->article->name }}
                                                                    </a>
                                                                </div>
                                                                @if($item->article->seller)
                                                                    <div class="d-flex align-items-center mt-1">
                                                                        <i class="fas fa-user-tie text-secondary me-2"></i>
                                                                        <span class="text-muted" style="font-size: 1rem;">
                                                                            Vendeur: {{ $item->article->seller->name }}
                                                                        </span>
                                                                    </div>
                                                                @endif
                                                            @else
                                                                <span class="text-muted">Article supprimé</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-end align-middle">{{ number_format($item->price ?? 0, 2) }} €</td>
                                                <td class="text-end align-middle">{{ $item->quantity ?? 1 }}</td>
                                                <td class="text-end align-middle">{{ number_format(($item->price ?? 0) * ($item->quantity ?? 1), 2) }} €</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-light border-0 h-100 rounded-3">
                                        <div class="card-body">
                                            <h6 class="card-title text-dark fw-bold mb-3"><i class="fas fa-shipping-fast me-2"></i>Adresse de livraison</h6>
                                            <address class="mb-0 text-muted">
                                                {{ $order->transaction->shipping_address ?? 'Non spécifiée' }}<br>
                                                {{ $order->transaction->shipping_postal_code ?? '' }} {{ $order->transaction->shipping_city ?? '' }}<br>
                                                {{ $order->transaction->shipping_country ?? '' }}
                                            </address>
                                            @if($order->shipping && $order->shipping->tracking_number)
                                                <div class="mt-2">
                                                    <strong>Numéro de suivi :</strong> 
                                                    {{ $order->shipping->tracking_number }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-light border-0 h-100 rounded-3">
                                        <div class="card-body">
                                            <h6 class="card-title text-dark fw-bold mb-3"><i class="fas fa-wallet me-2"></i>Détails de paiement</h6>
                                            <div class="d-flex justify-content-between text-muted mb-2">
                                                <span>Prix de l'article :</span>
                                                <span>{{ number_format($order->items->sum(fn($item) => ($item->price ?? 0) * ($item->quantity ?? 1)), 2, ',', ' ') }} €</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-muted mb-2">
                                                <span>Livraison:</span>
                                                <span>
                                                    @if ($order->shipping)
                                                        @php
                                                            $shippingCost = 0;
                                                            if ($order->shipping->shipping_method === 'express') {
                                                                $shippingCost = 10.00;
                                                            } elseif ($order->shipping->shipping_method === 'standard') {
                                                                $shippingCost = 5.00;
                                                            }
                                                        @endphp
                                                        {{ number_format($shippingCost, 2) }} €
                                                    @else
                                                        0.00 €
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between text-muted mb-2">
                                                <span>TVA:</span>
                                                <span>{{ number_format(($order->total_amount ?? 0) * 0.2, 2) }} €</span>
                                            </div>
                                            <hr class="my-2">
                                            <div class="d-flex justify-content-between fw-bold text-dark fs-5">
                                                <span>Total:</span>
                                                <span>{{ number_format($order->total_amount ?? 0, 2) }} €</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
<div class="d-flex justify-content-between align-items-center mt-3">
    @if ($order->status->value === App\Enums\OrderStatus::PAID->value || $order->status->value === App\Enums\OrderStatus::PROCESSING->value)
        <form action="{{ route('orders.cancel', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-outline-danger">
                <i class="fas fa-times me-1"></i> Annuler la commande
            </button>
        </form>
    {{-- Vérifie si un litige existe pour cette commande --}}
    @elseif ($order->dispute)
        <a href="{{ route('disputes.show', $order->dispute->id) }}" class="btn btn-warning">
            <i class="fas fa-comments me-1"></i> Voir le litige
        </a>
    {{-- Si le statut est COMPLETED ou SHIPPED et qu'il n'y a pas de litige --}}
    @elseif ($order->status->value === App\Enums\OrderStatus::COMPLETED->value || $order->status->value === App\Enums\OrderStatus::SHIPPED->value)
        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#disputeModal" data-order-id="{{ $order->id }}">
            <i class="fas fa-gavel me-1"></i> Ouvrir un litige
        </button>
    @else
        <div></div>
    @endif


                                <div class="btn-group">
                                    {{-- Bouton Suivi --}}
                                    @if ($order->shipping && $order->shipping->label_url)
                                        <a href="{{ $order->shipping->label_url }}" class="btn btn-outline-primary" target="_blank">
                                            <i class="fas fa-truck me-1"></i> Suivi
                                        </a>
                                    @else
                                        <a href="#" class="btn btn-outline-primary disabled">
                                            <i class="fas fa-truck me-1"></i> Suivi
                                        </a>
                                    @endif

                                    {{-- Bouton Code de validation --}}
                                    @if($order->transaction && $order->transaction->validation_code)
                                        <a href="#" class="btn btn-outline-secondary ms-2" 
                                           data-bs-toggle="modal" 
                                           data-bs-target="#validationCodeModal" 
                                           data-code="{{ $order->transaction->validation_code }}">
                                            <i class="fas fa-file-invoice me-1"></i> Code de validation
                                        </a>
                                    @else
                                        <a href="#" class="btn btn-outline-secondary disabled ms-2">
                                            <i class="fas fa-file-invoice me-1"></i> Pas de code de validation
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    @endif
</div>

<div class="modal fade" id="validationCodeModal" tabindex="-1" aria-labelledby="validationCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 rounded-top-3">
                <h5 class="modal-title fw-bold" id="validationCodeModalLabel">Code de validation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-5">
                <p class="mb-0 text-muted">Votre code de validation pour cette commande est :</p>
                <h2 class="fw-bold text-primary display-4 mt-2" id="modalValidationCode"></h2>
                <hr class="my-4">
                <small class="text-muted d-block">
                    Communiquez ce code au vendeur une fois que vous avez reçu l'article pour que la transaction soit complétée.
                </small>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
    <div class="modal fade dispute-modal" id="disputeModal" tabindex="-1" aria-labelledby="disputeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header modal-header-danger">
                    <h5 class="modal-title text-white" id="disputeModalLabel">
                        <i class="fas fa-exclamation-triangle dispute-icon"></i>Ouvrir un litige
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="disputeForm" action="{{ route('disputes.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- Indicateur d'étapes -->
                        <div class="step-indicator mb-4">
                            <div class="step-1">
                                <div class="step active">1</div>
                                <span class="step-label">Détails</span>
                            </div>
                            <div class="step-2">
                                <div class="step">2</div>
                                <span class="step-label">Description</span>
                            </div>
                            <div class="step-3">
                                <div class="step">3</div>
                                <span class="step-label">Confirmation</span>
                            </div>
                        </div>
                        
                        <input type="hidden" name="order_id" id="disputeOrderId">
                        
                        <div class="mb-4">
                            <label for="disputeSubject" class="form-label">
                                <i class="fas fa-flag me-1 text-danger"></i>Sujet du litige
                            </label>
                            <input type="text" class="form-control" id="disputeSubject" name="reasons" required 
                                   placeholder="Ex: Article non reçu, Article endommagé, etc.">
                            <div class="form-text">Décrivez brièvement la nature du problème</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="disputeMessage" class="form-label">
                                <i class="fas fa-comment-dots me-1 text-danger"></i>Description détaillée
                            </label>
                            <textarea class="form-control" id="disputeMessage" name="content" rows="5" required 
                                      placeholder="Décrivez en détail le problème rencontré, incluez toutes les informations pertinentes..."></textarea>
                            <div class="character-count" id="messageCharCount">0/1000 caractères</div>
                            <div class="form-text">Plus vous fournirez de détails, plus nous pourrons vous aider rapidement</div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <div class="d-flex">
                                <i class="fas fa-info-circle me-2 mt-1 text-info"></i>
                                <div>
                                    <strong>Important:</strong> Notre équipe examinera votre litige sous 24-48 heures. 
                                    Vous serez notifié par email des mises à jour.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center border-0 pt-0">
                        <button type="button" class="btn btn-secondary btn-rounded px-4" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Annuler
                        </button>
                        <button type="submit" class="btn btn-danger btn-rounded px-4">
                            <i class="fas fa-paper-plane me-1"></i>Soumettre le litige
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var validationCodeModal = document.getElementById('validationCodeModal');

        if (validationCodeModal) {
            validationCodeModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var validationCode = button.getAttribute('data-code');
                var modalCodeElement = validationCodeModal.querySelector('#modalValidationCode');
                
                if (modalCodeElement) {
                    modalCodeElement.textContent = validationCode;
                }
            });
        }
    });
    document.addEventListener('DOMContentLoaded', function () {
        var disputeModal = document.getElementById('disputeModal');

        if (disputeModal) {
            disputeModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var orderId = button.getAttribute('data-order-id');
                var form = this.querySelector('#disputeForm');
                
                form.querySelector('#disputeOrderId').value = orderId;
            });
        }
    });
      document.addEventListener('DOMContentLoaded', function() {
            const disputeModal = document.getElementById('disputeModal');
            const disputeMessage = document.getElementById('disputeMessage');
            const charCount = document.getElementById('messageCharCount');
            
            // Compteur de caractères pour la description
            if (disputeMessage && charCount) {
                disputeMessage.addEventListener('input', function() {
                    const length = this.value.length;
                    charCount.textContent = `${length}/1000 caractères`;
                    
                    // Changer la couleur en fonction de la longueur
                    if (length > 800) {
                        charCount.classList.add('warning');
                        charCount.classList.remove('danger');
                    } else if (length > 950) {
                        charCount.classList.remove('warning');
                        charCount.classList.add('danger');
                    } else {
                        charCount.classList.remove('warning', 'danger');
                    }
                });
            }
            
            // Initialiser le modal de litige avec l'ID de commande
            if (disputeModal) {
                disputeModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const orderId = button.getAttribute('data-order-id');
                    const orderInput = document.getElementById('disputeOrderId');
                    
                    if (orderInput && orderId) {
                        orderInput.value = orderId;
                    }
                    
                    // Réinitialiser le formulaire quand le modal s'ouvre
                    const form = document.getElementById('disputeForm');
                    if (form) {
                        form.reset();
                        if (charCount) {
                            charCount.textContent = '0/1000 caractères';
                            charCount.classList.remove('warning', 'danger');
                        }
                    }
                });
            }
            
            // Validation du formulaire
            const disputeForm = document.getElementById('disputeForm');
            if (disputeForm) {
                disputeForm.addEventListener('submit', function(e) {
                    const subject = document.getElementById('disputeSubject').value.trim();
                    const message = document.getElementById('disputeMessage').value.trim();
                    
                    if (!subject || !message) {
                        e.preventDefault();
                        alert('Veuillez remplir tous les champs obligatoires.');
                        return false;
                    }
                    
                    // Vous pouvez ajouter ici une animation de chargement
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Traitement...';
                        submitBtn.disabled = true;
                    }
                });
            }
        });
</script>
@endsection

@section('styles')
<style>
    .card-header {
        cursor: pointer;
    }
    .accordion .card {
        border-radius: 0.75rem !important;
        overflow: hidden;
    }
    .badge {
        font-size: 0.85rem;
        padding: 0.35em 0.65em;
    }
    .table th {
        font-weight: 500;
        color: #6c757d;
    }
    .object-fit-cover {
        object-fit: cover;
        object-position: center;
    }
    .disabled {
        pointer-events: none;
        opacity: 0.6;
    }
    .dropdown-item.active {
        background-color: #0d6efd;
        color: white;
    }
    .btn-link {
        color: inherit;
    }
     :root {
            --primary-color: #4e73df;
            --danger-color: #e74a3b;
            --danger-gradient: linear-gradient(135deg, #e74a3b 0%, #c23525 100%);
            --success-color: #1cc88a;
            --light-bg: #f8f9fc;
            --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        body {
            background-color: #f8f9fc;
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .dispute-modal .modal-content {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }
        
        .modal-header-danger {
            background: var(--danger-gradient);
            border-bottom: none;
            padding: 1.5rem;
        }
        
        .modal-title {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d3e2;
            transition: all 0.2s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .form-text {
            font-size: 0.85rem;
            color: #858796;
        }
        
        .btn-rounded {
            border-radius: 2rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .btn-danger {
            background: var(--danger-gradient);
            border: none;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #c23525 0%, #a82a1b 100%);
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background-color: #858796;
            border: none;
        }
        
        .btn-secondary:hover {
            background-color: #717384;
            transform: translateY(-1px);
        }
        
        .dispute-icon {
            font-size: 1.5rem;
            margin-right: 0.5rem;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #e3e6f0;
            transform: translateY(-50%);
            z-index: 1;
        }
        
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: white;
            border: 2px solid #e3e6f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #b7b9cc;
            position: relative;
            z-index: 2;
        }
        
        .step.active {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            color: white;
        }
        
        .step-label {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: #858796;
            white-space: nowrap;
        }
        
        .step-1, .step-2, .step-3 {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        @media (max-width: 576px) {
            .modal-body {
                padding: 1.5rem;
            }
            
            .step-label {
                font-size: 0.7rem;
            }
        }
        
        .character-count {
            font-size: 0.8rem;
            color: #858796;
            text-align: right;
            margin-top: 0.25rem;
        }
        
        .character-count.warning {
            color: #f6c23e;
        }
        
        .character-count.danger {
            color: var(--danger-color);
        }
</style>
@endsection