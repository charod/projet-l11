@extends('layouts.app2')

@section('content')
<div class="container wallet-container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card balance-card mb-4 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4 p-md-5 text-center position-relative">
                    <div class="bg-soft-indigo rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-wallet2 fs-3 text-primary-indigo"></i>
                    </div>
                    <h2 class="h6 text-uppercase fw-800 ls-1 text-muted mb-2">Solde disponible</h2>
                    <div class="balance-amount text-indigo-night fw-900">
                         {{ number_format($wallet->balance / 100, 2) }} €
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-800 text-indigo-night mb-4">
                        <i class="bi bi-bank me-2 text-primary-indigo"></i>Demande de Retrait
                    </h4>
                    
                    <form id="withdrawalForm" method="POST" action="{{ route('wallet.withdraw') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-600 text-muted small uppercase">Montant à transférer</label>
                            <div class="input-group input-group-lg custom-input-group">
                                <input type="number" name="amount" class="form-control border-end-0" 
                                       id="withdrawalAmount" min="1" step="0.01" max="{{ $wallet->balance/100 }}" 
                                       placeholder="0.00" required>
                                <span class="input-group-text bg-white border-start-0 fw-bold text-indigo-night">€</span>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <small class="text-muted">Limite : {{ number_format($wallet->balance/100, 2) }} €</small>
                                <button type="button" class="btn btn-link btn-sm p-0 text-primary-indigo text-decoration-none fw-bold" 
                                        onclick="document.getElementById('withdrawalAmount').value = {{ $wallet->balance/100 }}">
                                    Tout retirer
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary-indigo btn-lg w-100 rounded-pill shadow-sm py-3 fw-bold">
                            <i class="bi bi-arrow-right-circle me-2"></i>Envoyer vers mon compte
                        </button>
                    </form>
                </div>
            </div>

      
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
    .ls-1 { letter-spacing: 0.05rem; }
    .fw-800 { font-weight: 800; }
    .fw-900 { font-weight: 900; }
    .text-indigo-night { color: #1e1b4b; }
    .text-primary-indigo { color: #4f46e5; }
    .bg-primary-indigo { background-color: #4f46e5; color: white; }
    .btn-primary-indigo { background-color: #4f46e5; border-color: #4f46e5; color: white; transition: all 0.3s; }
    .btn-primary-indigo:hover { background-color: #4338ca; border-color: #4338ca; color: white; transform: translateY(-2px); }

    .balance-card {
        background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0 !important;
        border-radius: 20px;
    }
    
    .balance-amount {
        font-size: 3.5rem;
        line-height: 1;
    }

    .custom-input-group .form-control {
        border-radius: 12px 0 0 12px;
        background-color: #f8fafc;
        font-weight: 700;
    }

    .custom-input-group .input-group-text {
        border-radius: 0 12px 12px 0;
    }

    /* Statuts Retraits */
    .status-pending { background-color: #fffbeb; color: #92400e; }
    .status-processed { background-color: #ecfdf5; color: #065f46; }
    .status-rejected { background-color: #fef2f2; color: #991b1b; }

    /* Soft Colors */
    .bg-soft-indigo { background-color: rgba(79, 70, 229, 0.1); }
    .bg-soft-emerald { background-color: rgba(16, 185, 129, 0.1); }
    .bg-soft-danger { background-color: rgba(239, 68, 68, 0.1); }

    .table thead th {
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
</style>
@endpush
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validation du formulaire
        const form = document.getElementById('withdrawalForm');
        const submitBtn = form.querySelector('.withdrawal-submit');
        const amountInput = document.getElementById('withdrawalAmount');
        
        form.addEventListener('submit', function(e) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Traitement en cours...
            `;
        });
        
        // Animation du solde
        if (document.querySelector('.balance-amount')) {
            const balanceElement = document.querySelector('.balance-amount');
            const balance = parseFloat(balanceElement.textContent.replace(',', ''));
            
            // Effet de comptage (optionnel)
            let start = 0;
            const end = balance;
            const duration = 1500;
            const stepTime = 20;
            const steps = duration / stepTime;
            const increment = end / steps;
            
            const timer = setInterval(() => {
                start += increment;
                if (start >= end) {
                    clearInterval(timer);
                    balanceElement.textContent = end.toFixed(2) + ' €';
                } else {
                    balanceElement.textContent = start.toFixed(2) + ' €';
                }
            }, stepTime);
        }
        
        // Gestion du montant maximum
        amountInput.addEventListener('input', function() {
            const maxAmount = parseFloat(amountInput.max);
            const enteredAmount = parseFloat(amountInput.value);
            
            if (enteredAmount > maxAmount) {
                amountInput.value = maxAmount.toFixed(2);
            }
        });
    });
</script>
@endpush