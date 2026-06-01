{{-- Section Retraits --}}
@foreach($withdrawals as $withdrawal)
    <tr class="border-bottom">
        <td class="ps-4 py-3">
            <div class="fw-bold text-indigo-night">Demande de retrait</div>
            <div class="text-muted small">{{ $withdrawal->created_at->format('d/m/Y H:i') }}</div>
        </td>
        <td>
            <span class="badge status-{{ $withdrawal->status }} rounded-pill px-3 py-2">
                {{ ucfirst($withdrawal->status) }}
            </span>
        </td>
        <td class="text-end pe-4 fw-900 text-danger">
            - {{ number_format($withdrawal->amount, 2) }} €
        </td>
    </tr>
@endforeach

{{-- Section Transactions --}}
@foreach($transactions as $transaction)
    <tr class="border-bottom">
        <td class="ps-4 py-3">
            <div class="fw-bold text-indigo-night">{{ $transaction->description }}</div>
            <div class="text-muted small">{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        </td>
        <td>
            <span class="badge {{ $transaction->type === 'credit' ? 'bg-soft-emerald text-success' : 'bg-soft-danger text-danger' }} rounded-pill px-3 py-2">
                {{ $transaction->type === 'credit' ? 'Crédit' : 'Débit' }}
            </span>
        </td>
        <td class="text-end pe-4 fw-900 {{ $transaction->type === 'credit' ? 'text-success' : 'text-danger' }}">
            {{ $transaction->type === 'credit' ? '+' : '-' }} {{ number_format($transaction->amount/100, 2) }} €
        </td>
    </tr>
@endforeach

@if($withdrawals->isEmpty() && $transactions->isEmpty())
    <tr>
        <td colspan="3" class="text-center py-5">
            <div class="text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Aucun mouvement pour le moment.
            </div>
        </td>
    </tr>
@endif