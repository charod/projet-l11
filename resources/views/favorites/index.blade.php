@extends('layouts.app2')

@section('content')
<div class="container py-5">
    {{-- Fil d'ariane / Retour --}}

    {{-- Header --}}
    <div class="mb-5">
        <h2 class="fw-800 text-indigo-night mb-1">Mes Favoris</h2>
        <p class="text-muted">Retrouvez les annonces qui vous ont tapé dans l'œil.</p>
    </div>

    {{-- Filtres --}}
    <div class="d-flex flex-wrap gap-2 mb-5">
        <a href="{{ route('user.favorites', ['user' => $user->id, 'type' => 'all']) }}" 
           class="btn {{ $filter === 'all' ? 'btn-indigo-night' : 'btn-outline-indigo-night' }} rounded-pill px-4 fw-700">
            Tous
        </a>
        <a href="{{ route('user.favorites', ['user' => $user->id, 'type' => 'articles']) }}" 
           class="btn {{ $filter === 'articles' ? 'btn-indigo-night' : 'btn-outline-indigo-night' }} rounded-pill px-4 fw-700">
            Articles
        </a>
        <a href="{{ route('user.favorites', ['user' => $user->id, 'type' => 'echanges']) }}" 
           class="btn {{ $filter === 'echanges' ? 'btn-indigo-night' : 'btn-outline-indigo-night' }} rounded-pill px-4 fw-700">
            Échanges
        </a>
        <a href="{{ route('user.favorites', ['user' => $user->id, 'type' => 'donations']) }}" 
           class="btn {{ $filter === 'donations' ? 'btn-indigo-night' : 'btn-outline-indigo-night' }} rounded-pill px-4 fw-700">
            Dons
        </a>
    </div>

    {{-- Grille des Favoris --}}
    <div class="row g-4" id="favorites-grid">
        {{-- Articles --}}
        @foreach($articles as $article)
            <div class="col-6 col-md-4 col-lg-3 favorite-col">
                @include('partials.card-favorite', ['item' => $article])
            </div>
        @endforeach

        {{-- Échanges --}}
        @foreach($echanges as $echange)
            <div class="col-6 col-md-4 col-lg-3 favorite-col">
                @include('partials.card-favorite', ['item' => $echange])
            </div>
        @endforeach

        {{-- Donations --}}
        @foreach($donations as $donation)
            <div class="col-6 col-md-4 col-lg-3 favorite-col">
                @include('partials.card-favorite', ['item' => $donation])
            </div>
        @endforeach

        {{-- Cas vide --}}
        @if($articles->isEmpty() && $echanges->isEmpty() && $donations->isEmpty())
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-light rounded-5">
                    <i class="bi bi-heartbreak display-4 text-muted opacity-50"></i>
                    <p class="mt-3 fw-600 text-indigo-night">Aucun favori trouvé dans cette catégorie.</p>
                    <a href="#" class="btn btn-primary-indigo rounded-pill mt-2">Explorer les annonces</a>
                </div>
            </div>
        @endif
    </div>

    {{-- Pagination (si nécessaire) --}}
    <div class="d-flex justify-content-center mt-5">
        @if($filter === 'articles') {{ $articles->links() }}
        @elseif($filter === 'echanges') {{ $echanges->links() }}
        @elseif($filter === 'donations') {{ $donations->links() }}
        @endif
    </div>
</div>
@endsection
@push('styles')
<style>
    .btn-indigo-night {
        background-color: #1e1b4b;
        color: white;
        border: 2px solid #1e1b4b;
    }
    .btn-outline-indigo-night {
        color: #1e1b4b;
        border: 2px solid #1e1b4b;
        background: transparent;
    }
    .btn-outline-indigo-night:hover {
        background-color: #1e1b4b;
        color: white;
    }
    .fw-800 { font-weight: 800 !important; }
    .rounded-5 { border-radius: 2rem !important; }
    .transition-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(30, 27, 75, 0.12) !important;
    }
    .btn-white {
        background: white;
        border: none;
    }
    .shadow-indigo-sm {
        box-shadow: 0 4px 15px rgba(30, 27, 75, 0.05);
    }
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('submit', function(e) {
    const form = e.target.closest('.favorite-toggle-form');
    
    if (form) {
        e.preventDefault();
        
        // On récupère la colonne pour un petit effet visuel immédiat
        const cardColumn = form.closest('.favorite-col');
        const formData = new FormData(form);

        // Désactiver le bouton pour éviter les doubles clics
        const btn = form.querySelector('button');
        if(btn) btn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            // Si le retrait est confirmé (peu importe le format du message)
            if (data.success || data.action === 'removed' || data.is_favorite === false) {
                
                // Petit effet de fondu pour montrer que c'est pris en compte
                cardColumn.style.transition = 'opacity 0.2s ease';
                cardColumn.style.opacity = '0.2';
                
                // Rechargement immédiat de la page pour réorganiser la grille proprement
                window.location.reload();
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            // En cas d'erreur, on recharge quand même pour être sûr de l'état
            window.location.reload();
        });
    }
});
</script>
@endpush