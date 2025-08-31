@extends('layouts.app2')
@section('content')
    <div class="container mt-4">
        <h1 class="fw-bold mb-4">Rapports de litiges</h1>
        
        @if ($disputeReports->isEmpty())
            <div class="alert alert-info">Aucun litige n'a été signalé pour le moment.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Litige</th>
                            <th>Acheteur</th>
                            <th>Vendeur</th>
                            <th>Raison</th>
                            <th>Description</th>
                            <th>Signalé par</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($disputeReports as $report)
                            <tr>
                                <td>{{ $report->dispute_id }}</td>
                                <td>{{ $report->dispute->user->name }}</td>
                                <td>{{ $report->dispute->seller->name }}</td>
                                <td>{{ $report->reason }}</td>
                                <td>{{ Str::limit($report->description, 50) }}</td>
                                <td>{{ $report->reporter->name }}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#resolveModal-{{ $report->dispute_id }}">
                                        Trancher
                                    </button>
                                </td>
                            </tr>
                            
                            <div class="modal fade" id="resolveModal-{{ $report->dispute_id }}" tabindex="-1" aria-labelledby="resolveModalLabel-{{ $report->dispute_id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="resolveModalLabel-{{ $report->dispute_id }}">Trancher le litige #{{ $report->dispute_id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('admin.disputes.resolve', $report->dispute->id) }}" method="POST">
                                                @csrf
                                                
                                                <div class="mb-3">
                                                    <label for="winner" class="form-label">Désigner le gagnant</label>
                                                    <select class="form-select" id="winner" name="winner" required>
                                                        <option value="{{ $report->dispute->user_id }}">Acheteur : {{ $report->dispute->user->name }}</option>
                                                        <option value="{{ $report->dispute->seller_id }}">Vendeur : {{ $report->dispute->seller->name }}</option>
                                                        <option value="none">Aucun gagnant (Solution alternative)</option>
                                                    </select>
                                                </div>

                                              <div class="mb-3">
    <label class="form-label">Qui prend en charge le remboursement ?</label>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="refund_payer" id="refund_seller-{{ $report->dispute_id }}" value="seller" checked>
        <label class="form-check-label" for="refund_seller-{{ $report->dispute_id }}">Le Vendeur rembourse</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="refund_payer" id="refund_buyer-{{ $report->dispute_id }}" value="buyer">
        <label class="form-check-label" for="refund_buyer-{{ $report->dispute_id }}">L'Acheteur rembourse</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="refund_payer" id="refund_none-{{ $report->dispute_id }}" value="none">
        <label class="form-check-label" for="refund_none-{{ $report->dispute_id }}">Pas de remboursement</label>
    </div>
</div>

                                                <div class="mb-3">
                                                    <label class="form-label">Qui prend en charge les frais de livraison initiaux ?</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="initial_shipping_payer" id="initial_shipping_seller-{{ $report->dispute_id }}" value="seller" checked>
                                                        <label class="form-check-label" for="initial_shipping_seller-{{ $report->dispute_id }}">Le Vendeur</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="initial_shipping_payer" id="initial_shipping_buyer-{{ $report->dispute_id }}" value="buyer">
                                                        <label class="form-check-label" for="initial_shipping_buyer-{{ $report->dispute_id }}">L'Acheteur</label>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Qui prend en charge les frais de retour ?</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="return_shipping_payer" id="return_shipping_seller-{{ $report->dispute_id }}" value="seller">
                                                        <label class="form-check-label" for="return_shipping_seller-{{ $report->dispute_id }}">Le Vendeur</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="return_shipping_payer" id="return_shipping_buyer-{{ $report->dispute_id }}" value="buyer" checked>
                                                        <label class="form-check-label" for="return_shipping_buyer-{{ $report->dispute_id }}">L'Acheteur</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="return_shipping_payer" id="return_shipping_none-{{ $report->dispute_id }}" value="none">
                                                        <label class="form-check-label" for="return_shipping_none-{{ $report->dispute_id }}">Pas de retour</label>
                                                    </div>
                                                </div>
                                                
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-success">Confirmer la décision</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $disputeReports->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection