@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="color: #333;">Arbitrages de Litiges</h1>
            <p class="text-muted small text-uppercase fw-bold">Dossiers en attente d'intervention</p>
        </div>
        <span class="badge rounded-pill px-4 py-2 shadow-sm" style="background-color: #e74545;">
            {{ $disputeReports->total() }} Signalements
        </span>
    </div>

    @if ($disputeReports->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="mb-3">
                <i class="bi bi-shield-check display-4" style="color: #e74545;"></i>
            </div>
            <h5 class="fw-bold">Tout est en ordre</h5>
            <p class="text-muted mb-0">Aucun litige ne nécessite d'arbitrage pour le moment.</p>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8f9fa;">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">ID LITIGE</th>
                            <th>PARTIES</th>
                            <th>RAISON / SIGNALEMENT</th>
                            <th>STATUT ACTUEL</th>
                            <th class="text-end pe-4">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($disputeReports as $report)
                            @php
                                $trans = $report->dispute->order->transaction;
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold text-dark">#{{ $report->dispute_id }}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="small"><strong class="text-muted">A:</strong> {{ $report->dispute->user->name }}</span>
                                        <span class="small"><strong class="text-muted">V:</strong> {{ $report->dispute->seller->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold" style="color: #333;">{{ $report->reason }}</div>
                                    <div class="small text-muted text-truncate" style="max-width: 250px;">
                                        Signalé par : {{ $report->reporter->name }} — {{ Str::limit($report->description, 60) }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill text-capitalize px-3 py-2" 
                                          style="background-color: rgba(231, 69, 69, 0.1); color: #e74545; border: 1px solid rgba(231, 69, 69, 0.2);">
                                        {{ str_replace('_', ' ', $report->dispute->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm text-white px-3 fw-bold shadow-sm" 
                                            style="background-color: #e74545; border-radius: 8px;"
                                            data-bs-toggle="modal" data-bs-target="#resolveModal-{{ $report->dispute_id }}">
                                        Trancher
                                    </button>
                                </td>
                            </tr>

                            {{-- MODAL DE RÉSOLUTION --}}
                            <div class="modal fade" id="resolveModal-{{ $report->dispute_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header border-0 p-4 pb-0">
                                            <h5 class="fw-bold">Résolution #{{ $report->dispute_id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        
                                        <div class="modal-body p-4">
                                            {{-- 1. RÉCAPITULATIF DES PRIX (TOP) --}}
                                            <div class="p-3 rounded-4 mb-4" style="background-color: #f8f9fa; border: 1px solid #eee;">
                                                <h6 class="fw-bold small text-uppercase mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Détails de la transaction</h6>
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <span>Prix Article :</span>
                                                    <span class="fw-bold text-dark">{{ number_format($trans->article_price / 100, 2) }} €</span>
                                                </div>
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <span>Frais Service (Marge) :</span>
                                                    <span class="fw-bold text-success">+ {{ number_format($trans->service_fee / 100, 2) }} €</span>
                                                </div>
                                                <div class="d-flex justify-content-between small mb-3">
                                                    <span>Frais de Port :</span>
                                                    <span class="fw-bold text-muted">{{ number_format($trans->shipping_price / 100, 2) }} €</span>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="small fw-bold">Total payé par l'acheteur :</span>
                                                    <span class="badge bg-dark px-2">{{ number_format($trans->amount / 100, 2) }} €</span>
                                                </div>
                                            </div>

                                            <form action="{{ route('admin.disputes.resolve', $report->dispute->id) }}" method="POST">
                                                @csrf
                                                <div class="mb-4">
                                                    <label class="form-label small fw-bold text-muted text-uppercase">Prendre une décision</label>
                                                    <select class="form-select border-2 shadow-none py-2 mb-3" 
                                                            id="decision-{{ $report->dispute_id }}" 
                                                            name="decision" required 
                                                            onchange="updateFinanceSummary({{ $report->dispute_id }}, {{ $trans->article_price / 100 }}, {{ $trans->amount / 100 }}, {{ $trans->service_fee / 100 }}, {{ $trans->shipping_price / 100 }})">
                                                        <option value="" selected disabled>Choisir une issue...</option>
                                                        <option value="winner_seller">Le Vendeur gagne (Fonds libérés)</option>
                                                        <option value="winner_buyer">L'Acheteur gagne (Remboursement article)</option>
                                                        <option value="split_50">Partage 50/50 (Net Article)</option>
                                                        <option value="return_required">Retour Requis</option>
                                                    </select>
                                                </div>

                                                <div id="return-details-{{ $report->dispute_id }}" style="display:none;" class="p-3 rounded-4 border-dashed mb-4 bg-light text-center">
                                                     <label class="form-label small fw-bold text-muted text-uppercase d-block">Frais de retour payés par :</label>
                                                     <div class="btn-group w-100" role="group">
                                                        <input type="radio" class="btn-check" name="return_shipping_payer" id="seller-{{ $report->dispute_id }}" value="seller" checked>
                                                        <label class="btn btn-outline-secondary small" for="seller-{{ $report->dispute_id }}">Vendeur</label>
                                                        
                                                        <input type="radio" class="btn-check" name="return_shipping_payer" id="buyer-{{ $report->dispute_id }}" value="buyer">
                                                        <label class="btn btn-outline-secondary small" for="buyer-{{ $report->dispute_id }}">Acheteur</label>
                                                     </div>
                                                </div>

                                                {{-- 2. IMPACT FINANCIER (BAS) --}}
                                                <div id="finance-summary-{{ $report->dispute_id }}" class="p-3 rounded-4 mb-4" style="background-color: #fffaf0; border: 1px solid #ffeeba;">
                                                    <h6 class="fw-bold small text-uppercase mb-3 text-warning-emphasis"><i class="bi bi-calculator me-2"></i>Impact Financier Final</h6>
                                                    <div class="d-flex justify-content-between small mb-1">
                                                        <span>Remboursement Acheteur :</span>
                                                        <span id="calc-buyer-{{ $report->dispute_id }}" class="fw-bold text-dark">0.00 €</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between small mb-1">
                                                        <span>Versement Vendeur :</span>
                                                        <span id="calc-seller-{{ $report->dispute_id }}" class="fw-bold text-dark">0.00 €</span>
                                                    </div>
                                                    <hr>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="small fw-bold text-success">Marge Plateforme conservée :</span>
                                                        <span class="fw-bold text-success">{{ number_format($trans->service_fee / 100, 2) }} €</span>
                                                    </div>
                                                </div>

                                                <div class="d-grid gap-2">
                                                    <button type="submit" class="btn text-white fw-bold py-3 shadow-danger-custom" style="background-color: #e74545; border-radius: 12px;">
                                                        Confirmer l'arbitrage
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $disputeReports->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<style>
    .border-dashed { border: 2px dashed #dee2e6 !important; }
    .shadow-danger-custom { box-shadow: 0 4px 14px 0 rgba(231, 69, 69, 0.3); }
    .table-hover tbody tr:hover { background-color: rgba(231, 69, 69, 0.02); }
    .text-warning-emphasis { color: #856404; }
</style>

<script>
function updateFinanceSummary(id, price, total, fee, shipping) {
    const decision = document.getElementById('decision-' + id).value;
    const returnSection = document.getElementById('return-details-' + id);
    const buyerTxt = document.getElementById('calc-buyer-' + id);
    const sellerTxt = document.getElementById('calc-seller-' + id);

    // Reset affichage section retour
    returnSection.style.display = (decision === 'return_required') ? 'block' : 'none';

    if (decision === 'winner_seller') {
        buyerTxt.innerText = "0.00 €";
        sellerTxt.innerText = price.toFixed(2) + " €";
    } 
    else if (decision === 'winner_buyer') {
        // Rembourse seulement l'article (total - marge - port)
        let refund = total - fee - shipping;
        buyerTxt.innerText = refund.toFixed(2) + " €";
        sellerTxt.innerText = "0.00 €";
    } 
    else if (decision === 'split_50') {
        let half = (price / 2);
        buyerTxt.innerText = half.toFixed(2) + " €";
        sellerTxt.innerText = half.toFixed(2) + " €";
    }
    else {
        buyerTxt.innerText = "0.00 €";
        sellerTxt.innerText = "0.00 €";
    }
}
</script>
@endsection