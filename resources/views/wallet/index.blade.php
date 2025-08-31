@extends('layouts.app2')

@section('content')
<div class="container wallet-container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Carte de solde -->
            <div class="card balance-card mb-4 shadow-sm">
                <div class="card-body text-center py-4">
                    <h3 class="card-title mb-3">
                        <i class="fas fa-wallet me-2"></i>Votre Solde
                    </h3>
                           <div class="text-muted mt-2">Solde disponible</div>
                    <div class="balance-amount display-4 fw-bold text-primary">
                        {{ number_format($wallet->balance / 100, 2) }} €
                    </div>
             
                </div>
            </div>

            <!-- Formulaire de retrait -->
            <div class="card withdrawal-card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>Demande de Retrait
                    </h4>
                </div>
                <div class="card-body">
                    <form id="withdrawalForm" method="POST" action="{{ route('wallet.withdraw') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Montant à retirer (€)</label>
                            <div class="input-group">
                                <input type="number" name="amount" class="form-control form-control-lg" 
                                       id="withdrawalAmount" min="1" step="0.01" max="{{ $wallet->balance }}" 
                                       placeholder="50.00" required>
                                <span class="input-group-text">.00 €</span>
                            </div>
                            <div class="form-text">Solde maximum: {{ number_format($wallet->balance/100, 2) }} €</div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 withdrawal-submit">
                            <i class="fas fa-paper-plane me-2"></i>Demander le retrait
                        </button>
                    </form>
                </div>
            </div>

            <!-- Historique -->
            <div class="card history-card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        <i class="fas fa-history me-2"></i>Historique des Retraits
                    </h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($withdrawals as $withdrawal)
                                    <tr>
                                        <td>{{ $withdrawal->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="fw-bold">{{ number_format($withdrawal->amount, 2) }} €</td>
                                        <td>
                                            <span class="badge status-{{ $withdrawal->status }}">
                                                {{ ucfirst($withdrawal->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3"></i><br>
                                            Aucune demande pour le moment.
                                        </td>
                                    </tr>
                                @endforelse
                                @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->description }}</td>
                            <td class="fw-bold {{ $transaction->type === 'credit' ? 'text-success' : 'text-danger' }}">
                                @if($transaction->type === 'credit')
                                    +
                                @else
                                    -
                                @endif
                                {{ number_format($transaction->amount/100, 2) }} €
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-3"></i><br>
                                Aucune transaction pour le moment.
                            </td>
                        </tr>
                    @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .wallet-container {
        max-width: 800px;
    }
    
    .balance-card {
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .balance-amount {
        font-size: 2.5rem;
        letter-spacing: 1px;
    }
    
    .withdrawal-card {
        border-radius: 12px;
        border: none;
    }
    
    .history-card {
        border-radius: 12px;
        border: none;
    }
    
    .badge.status-pending {
        background-color: #fff3cd;
        color: #856404;
    }
    
    .badge.status-processed {
        background-color: #d1e7dd;
        color: #0f5132;
    }
    
    .badge.status-rejected {
        background-color: #f8d7da;
        color: #842029;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    #withdrawalAmount {
        font-size: 1.1rem;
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