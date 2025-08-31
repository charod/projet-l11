@extends('layouts.app')

@section('content')
<div class="container my-4">
  <h1>Articles à moins de {{ $radius }} km de votre position</h1>
@if(request()->has('lat'))
<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle"></i> 
    Affichage des échanges dans un rayon de {{ request('radius', 10) }} km 
    @if(request('category_id'))
        de la catégorie {{ $categories->find(request('category_id'))->name }}
    @endif
</div>
@endif

  @if($echanges->count())
    <div class="row">
      @foreach($echanges as $echange)
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            @if($photo = $echange->photos->first())
              <img src="{{ $photo->url }}" class="card-img-top" style="height:200px; object-fit:cover;">
            @endif
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">{{ $echange->name }}</h5>
              <p class="card-text">{{ Str::limit($echange->description, 100) }}</p>
            
              <p class="text-muted">Distance : {{ round($echange->distance, 2) }} km</p>
              <a href="{{ route('echanges.show', $echange) }}" class="btn btn-sm btn-outline-primary">Voir détail</a>
            </div>
          </div>
        </div>
      @endforeach
      <div class="container my-5">

    <!-- Bouton Retour -->
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            ← Retour
        </a>
    </div>
    
    <h1 class="mb-4 text-center text-primary">Recherche d'articles</h1>

    </div>

    <div class="d-flex justify-content-center">
      {{ $echanges->appends(compact('lat','lng','radius'))->links() }}
    </div>
  @else
    <p class="text-center">Aucun article trouvé dans ce rayon.</p>
  @endif
</div>
@endsection
