@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <p>
    Nom d'utilisateur: {{ $user->name }} 
    @if ($user->is_kyc_verified)
        <span class="badge bg-success" title="Compte vérifié">
            <i class="bi bi-patch-check-fill"></i> Vérifié
        </span>
    @endif
</p>
        </h1>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-primary h-100">
                <div class="card-body text-center">
                    <h3 class="card-title text-primary">
                        <i class="fas fa-chart-line"></i> Statistiques
                    </h3>
                    <div class="display-4 fw-bold text-primary mb-3">
                        {{ number_format($user->moyenneAvis(), 1) }}/5
                    </div>
                    <div class="star-rating mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($user->moyenneAvis()))
                                <i class="fas fa-star text-warning"></i>
                            @elseif($i - 0.5 <= $user->moyenneAvis())
                                <i class="fas fa-star-half-alt text-warning"></i>
                            @else
                                <i class="far fa-star text-warning"></i>
                            @endif
                        @endfor
                    </div>
                    <div class="d-flex justify-content-around">
                        <div>
                            <div class="h5 mb-0">{{ $avisCount }}</div>
                            <small class="text-muted">Total avis</small>
                        </div>
                        <div>
                            <div class="h5 mb-0">{{ $avisCountLastMonth }}</div>
                            <small class="text-muted">Ce mois-ci</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">
                        <i class="fas fa-filter me-2"></i>Filtrer les avis
                    </h3>
                    <div class="btn-group" role="group">
                        <a href="{{ request()->fullUrlWithQuery(['rating' => '']) }}" 
                           class="btn btn-outline-secondary {{ !request('rating') ? 'active' : '' }}">
                            Tous
                        </a>
                        @for($i = 5; $i >= 1; $i--)
                            <a href="{{ request()->fullUrlWithQuery(['rating' => $i]) }}" 
                               class="btn btn-outline-secondary {{ request('rating') == $i ? 'active' : '' }}">
                                {{ $i }} <i class="fas fa-star text-warning"></i>
                            </a>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @forelse($avis as $review)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="rating-display mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->note)
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                                <span class="ms-2 fw-bold">{{ $review->note }}/5</span>
                            </div>
                            
                            @if($review->commentaire)
                                <p class="lead mb-2">"{{ $review->commentaire }}"</p>
                            @endif
                        </div>
                        <span class="badge bg-light text-dark">
                            {{ $review->created_at->isoFormat('LL') }}
                        </span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if ($review->author)
                                <a href="{{ route('profile', $review->author->id) }}" class="text-decoration-none">
                                    <i class="fas fa-user me-1"></i>
                                    {{ $review->author->name }}
                                </a>
                            @else
                                <span class="text-muted">
                                    <i class="fas fa-user-slash me-1"></i>
                                    Utilisateur inconnu
                                </span>
                            @endif
                        </div>
                        
                        @if($review->article)
                            <a href="{{ route('articles.show', $review->article) }}" 
                               class="badge bg-primary text-decoration-none">
                                <i class="fas fa-box-open me-1"></i>
                                {{ Str::limit($review->article->name, 20) }}
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-4">
                    <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                    <p class="h4 text-muted">Aucun avis trouvé</p>
                </div>
            @endforelse
            
            @if($avis->hasPages())
                <div class="mt-4">
                    {{ $avis->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .rating-display {
        font-size: 1.2rem;
        line-height: 1;
    }
    .star-rating {
        font-size: 1.5rem;
    }
    .card {
        border-radius: 0.5rem;
    }
    .badge {
        border-radius: 0.25rem;
    }
</style>
@endsection