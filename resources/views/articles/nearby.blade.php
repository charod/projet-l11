@extends('layouts.app2')

@section('content')
@include('articles.partials.search-bar')


    <h1 class="fw-800 mb-4" style="font-size: 1.5rem;">
        <i class="bi bi-geo-alt-fill text-danger me-2"></i>
        Articles à moins de {{ $radius }} km
    </h1>
    @if($articles->count())

        <div class="row g-3"> {{-- g-3 pour un espacement harmonieux entre les cartes --}}
            @foreach($articles as $article)
                <div class="col-6 col-md-4 col-lg-3 mb-3">
                    {{-- Inclusion de ton partial premium --}}
                    @include('articles.partials.article-card', ['article' => $article])
                </div>
            @endforeach
        </div>

     

        {{-- Pagination avec conservation des paramètres de recherche --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->appends(compact('lat','lng','radius'))->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
            <p class="mt-3 text-muted">Aucun article trouvé dans ce rayon.</p>
            <a href="{{ route('articles.index') }}" class="btn btn-primary rounded-pill mt-2">Voir toute la France</a>
        </div>
    @endif
</div>
@endsection