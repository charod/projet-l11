@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Laisser un avis</h4>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('avis.store') }}">
                        @csrf

                        <!-- Champ caché pour article_id si on évalue un article -->
                        @isset($article)
                            <input type="hidden" name="article_id" value="{{ $article->id }}">
                        @endisset

                        <div class="mb-3">
                            <label for="user_id" class="form-label">Utilisateur à évaluer *</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Sélectionnez un utilisateur</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $article->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                      
                        <div class="mb-3">
                            <label class="form-label">Note *</label>
                            <div class="rating">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="star{{ $i }}" name="note" value="{{ $i }}" {{ old('note') == $i ? 'checked' : '' }} required>
                                    <label for="star{{ $i }}" title="{{ $i }} étoile{{ $i > 1 ? 's' : '' }}">★</label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="commentaire" class="form-label">Commentaire (optionnel)</label>
                            <textarea class="form-control" id="commentaire" name="commentaire" rows="4" maxlength="1000">{{ old('commentaire') }}</textarea>
                            <div class="form-text">Maximum 1000 caractères</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary me-md-2">Annuler</a>
                            <button type="submit" class="btn btn-primary">Envoyer l'avis</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .rating > input { display: none; }
    .rating > label {
        position: relative;
        width: 1.1em;
        font-size: 2rem;
        color: #FFD700;
        cursor: pointer;
    }
    .rating > label:hover,
    .rating > label:hover ~ label,
    .rating > input:checked ~ label {
        color: #ffc107;
    }
</style>
@endsection