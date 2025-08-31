@extends('layouts.app')

@section('content')
<style>
    .btn-favorite {
        transition: all 0.3s ease;
    }
    .btn-favorite:hover {
        transform: scale(1.1);
    }
    .bi-heart-fill {
        color: #dc3545;
    }
    .card-img-top {
        height: 200px;
        object-fit: cover;
    }
</style>

<div class="container">
    <h1>Mes échanges favoris</h1>
    
    @if($favorites->isEmpty())
        <div class="alert alert-info">
            Vous n'avez aucun échange favori pour le moment.
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($favorites as $favorite)
                @if($favorite->echange)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            @if($favorite->echange->photos->isNotEmpty())
                                <img src="{{ Storage::url($favorite->echange->photos->first()->url) }}" 
                                     class="card-img-top" 
                                     style="height: 200px; object-fit: cover;" 
                                     alt="{{ $favorite->echange->name }}">
                            @endif
                            
                            <div class="card-body">
                                <h5 class="card-title">{{ $favorite->echange->name }}</h5>
                                <p class="card-text">{{ Str::limit($favorite->echange->description, 100) }}</p>
                            </div>
                            
                            <div class="card-footer">
                                <form action="{{ route('echanges.favorite', $favorite->echange) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        Retirer des favoris
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
@endsection