@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h3 class="mb-0"><i class="bi bi-star-fill me-2"></i> Laisser un avis</h3>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-warning">
                            {{ session('warning') }}
                        </div>
                    @endif
                    @if (session('error')) {{-- Ajouté pour afficher l'erreur du contrôleur AvisController --}}
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('avis.store') }}" method="POST">
                        @csrf

                        {{-- Section pour l'entité évaluée --}}
                        @if (isset($article) && $article)
                            <div class="mb-3">
                                <label class="form-label fw-bold">Article évalué :</label>
                                <p class="mb-1"><a href="{{ route('articles.show', $article->id) }}" target="_blank">{{ $article->name }}</a></p>
                                <input type="hidden" name="article_id" value="{{ $article->id }}">
                                <input type="hidden" name="user_id" value="{{ $user->id }}"> {{-- Utiliser $user ici --}}
                                <p class="mb-0 text-muted">Vendeur : {{ $user->name }}</p> {{-- Utiliser $user ici --}}
                            </div>
                        @elseif (isset($echange) && $echange)
                            <div class="mb-3">
                                <label class="form-label fw-bold">Échange évalué :</label>
                                <p class="mb-1"><a href="{{ route('echanges.show', $echange->id) }}" target="_blank">{{ $echange->name }}</a></p>
                                <input type="hidden" name="echange_id" value="{{ $echange->id }}">
                                <input type="hidden" name="user_id" value="{{ $user->id }}"> {{-- Utiliser $user ici --}}
                                <p class="mb-0 text-muted">Partie évaluée : {{ $user->name }}</p> {{-- Utiliser $user ici --}}
                            </div>
                        @elseif (isset($transaction) && $transaction)
                            <div class="mb-3">
                                <label class="form-label fw-bold">Transaction évaluée :</label>
                                <p class="mb-1">Transaction #{{ $transaction->id }}</p>
                                <input type="hidden" name="transaction_id" value="{{ $transaction->id }}">
                                <input type="hidden" name="user_id" value="{{ $user->id }}"> {{-- Utiliser $user ici --}}
                                <p class="mb-0 text-muted">Partie évaluée : {{ $user->name }}</p> {{-- Utiliser $user ici --}}
                            </div>
                        @endif
                        


                        <div class="mb-4">
                            <label for="note" class="form-label">Note :</label>
                            <div class="d-flex align-items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="note" id="note{{ $i }}" value="{{ $i }}" required>
                                        <label class="form-check-label" for="note{{ $i }}">{{ $i }} <i class="bi bi-star-fill text-warning"></i></label>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="comment" class="form-label">Commentaire (facultatif) :</label>
                            <textarea name="comment" id="comment" rows="4" class="form-control" placeholder="Décrivez votre expérience..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-send-fill me-2"></i> Soumettre l'avis</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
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