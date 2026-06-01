@extends('layouts.app2')

@section('content')
<div class="container mt-4 px-2 px-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <h4 class="fw-800 text-indigo-night mb-0">
                <i class="bi bi-clock-history me-2 text-primary"></i>Transactions
            </h4>
        </div>

        <div class="card-body p-0 mt-2">
            {{-- VUE TABLEAU (Visible uniquement sur tablette et PC : d-none d-md-block) --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 border-0">Détails</th>
                            <th class="border-0">Type / Statut</th>
                            <th class="border-0 text-end pe-4">Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @include('partials.transaction-rows')
                    </tbody>
                </table>
            </div>

            {{-- VUE MOBILE (Visible uniquement sur téléphone : d-md-none) --}}
            <div class="d-md-none">
                @forelse(array_merge($withdrawals->all(), $transactions->all()) as $item)
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                        <div style="flex: 1;">
                            <div class="fw-bold text-indigo-night text-truncate" style="max-width: 200px;">
                                {{ $item->description ?? 'Demande de retrait' }}
                            </div>
                            <div class="text-muted small">
                                {{ $item->created_at->format('d/m/Y H:i') }}
                            </div>
                            <div class="mt-1">
                                @if(isset($item->status)) {{-- C'est un retrait --}}
                                    <span class="badge status-{{ $item->status }} rounded-pill px-2 py-1 small">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @else {{-- C'est une transaction --}}
                                    <span class="badge {{ $item->type === 'credit' ? 'bg-soft-emerald text-success' : 'bg-soft-danger text-danger' }} rounded-pill px-2 py-1 small">
                                        {{ $item->type === 'credit' ? 'Crédit' : 'Débit' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="text-end ms-3">
                            <span class="fw-900 fs-5 {{ ($item->type ?? '') === 'credit' ? 'text-success' : 'text-danger' }}">
                                {{ (isset($item->status) || $item->type === 'debit') ? '-' : '+' }} 
                                {{ number_format(($item->amount / (isset($item->status) ? 1 : 100)), 2) }} €
                            </span>
                            <i class="bi bi-chevron-right text-muted small ms-1"></i>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2 text-muted"></i>
                        <div class="text-muted">Aucun mouvement pour le moment.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
    /* Badges doux pour Indigo Night */
    .bg-soft-emerald { background-color: rgba(16, 185, 129, 0.1); }
    .bg-soft-danger { background-color: rgba(239, 68, 68, 0.1); }
    
    /* Statuts pour les retraits */
    .status-pending { background-color: rgba(245, 158, 11, 0.1); color: #d97706; }
    .status-completed { background-color: rgba(16, 185, 129, 0.1); color: #059669; }
    
    /* Optimisation Mobile */
    @media (max-width: 767.98px) {
        .fw-800 { font-size: 1.1rem; }
        .fw-900 { font-size: 1rem !important; }
        .card-header { padding: 1.25rem !important; }
    }

    /* Animation au clic sur mobile */
    .d-md-none .border-bottom:active {
        background-color: #f8fafc;
    }
</style>
@endpush