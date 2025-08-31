@extends('layouts.app')

@section('content')
<div class="container my-4">
  <h1>Articles à moins de {{ $radius }} km de votre position</h1>


  @if($articles->count())
    <div class="row">
      @foreach($articles as $article)
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            @if($photo = $article->photos->first())
              <img src="{{ $photo->url }}" class="card-img-top" style="height:200px; object-fit:cover;">
            @endif
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">{{ $article->name }}</h5>
              <p class="card-text">{{ Str::limit($article->description, 100) }}</p>
              <p class="mt-auto"><strong>{{ $article->price }} €</strong></p>
              <p class="text-muted">Distance : {{ round($article->distance, 2) }} km</p>
              <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-primary">Voir détail</a>
            </div>
          </div>
          
        </div>
      @endforeach
       <div class="mb-4" style="z-index: 9999; position: relative; background: rgb(220, 59, 19);">
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
        ← Retour
    </a>
</div>
    </div>

    <div class="d-flex justify-content-center">
      {{ $articles->appends(compact('lat','lng','radius'))->links() }}
    </div>
  @else
    <p class="text-center">Aucun article trouvé dans ce rayon.</p>
  @endif
</div>
@endsection
