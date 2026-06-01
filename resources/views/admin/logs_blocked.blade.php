@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Historique des contenus bloqués</h3>
        <a href="{{ route('admin.keywords.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left me-2"></i>Retour à la gestion
        </a>
    </div>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Utilisateur</th>
                    <th>Phrase Détectée</th>
                    <th>Titre tenté</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="fw-bold">{{ $log->user->name ?? 'Utilisateur supprimé' }}</span><br>
                        <small class="text-muted">ID: {{ $log->user_id }}</small>
                    </td>
                    <td><span class="badge bg-danger">{{ $log->detected_phrase }}</span></td>
                    <td>{{ Str::limit($log->attempted_title, 40) }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modal{{ $log->id }}">
                            Détails
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Aucun blocage enregistré pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        {{ $logs->links() }} {{-- Pagination --}}
    </div>
</div>
@endsection