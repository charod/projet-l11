@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Vos offres et ventes </h1>

    @if($articles->isEmpty())
        <div class="alert alert-info" role="alert">
            Aucun article n'est actuellement marqué comme "vente en cours".
        </div>
    @else
        {{-- Change row-cols to display articles in a single column --}}
        <div class="row row-cols-1 g-4">
            @foreach ($articles as $article)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        {{-- Make the entire image or placeholder clickable --}}
                        <a href="{{ route('articles.show', $article) }}" class="text-decoration-none d-block">
                            @if($article->photos->count() > 0)
                                <img src="{{ $article->photos->first()->url }}" class="card-img-top" alt="Image de {{ $article->name }}" style="height: 350px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span class="text-muted">Pas d'image</span>
                                </div>
                            @endif
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2">
                                {{-- Keep the title clickable too for redundancy/UX --}}
                                <a href="{{ route('articles.show', $article) }}" class="text-decoration-none text-dark">
                                    {{ $article->name }}
                                </a>
                            </h5>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-primary">{{ $article->category->name }}</span>
                                <span class="badge bg-success">{{ number_format($article->price, 2) }} €</span>
                                @if($article->city)
                                <span class="badge bg-info text-dark">
                                    <i class="bi bi-geo-alt"></i> {{ $article->city->name }}
                                </span>
                                @endif
                                {{-- BADGE "VENTE EN COURS" --}}
                                @if($article->is_sold)
                                    <span class="badge bg-danger ms-auto">
                                        <i class="bi bi-tag-fill me-1"></i> Vente en cours
                                    </span>
                                @endif
                            </div>
                            <p class="card-text flex-grow-1">{{ Str::limit($article->description, 100) }}</p>
                            {{-- The "Voir l'article" button is removed --}}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }} {{-- Affiche les liens de pagination --}}
        </div>
    @endif
</div>
@endsection