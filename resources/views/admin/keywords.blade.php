@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestion des phrases interdites</h3>
        <a href="{{ route('admin.keywords.logs') }}" class="btn btn-outline-secondary">
            <i class="bi bi-journal-text me-2"></i>Voir l'historique des blocages
        </a>
    </div>
    
    <form action="{{ route('admin.keywords.store') }}" method="POST" class="d-flex mb-4">
        @csrf
        <input type="text" name="phrase" class="form-control me-2" placeholder="Ex: chien à vendre" required>
        <button type="submit" class="btn btn-primary text-nowrap">Ajouter la phrase</button>
    </form>

    <div class="card shadow-sm">
        <ul class="list-group list-group-flush">
            @foreach($keywords as $keyword)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $keyword->phrase }}</strong>
                        <span class="badge bg-light text-dark border ms-2">
                            Détecté {{ $keyword->hit_count ?? 0 }} fois
                        </span>
                    </div>
                    
                    <form action="{{ route('admin.keywords.destroy', $keyword) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette phrase ?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection