@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-5 justify-content-between">
        <div class="d-flex align-items-center">
            <h2 class="fw-800 text-indigo-night mb-0">{{ $category->name }}</h2>
            <div class="ms-4 d-none d-md-block" style="height: 2px; width: 60px; background: #4f46e5;"></div>
        </div>
        <span class="badge bg-soft-indigo px-3 py-2 rounded-pill fw-700 border border-indigo-subtle">
            {{ $articles->total() }} articles
        </span>
    </div>

    <div class="row g-3 g-md-4" id="articles-container">
        @include('articles.partials.load_more')
    </div>

    {{-- Spinner de chargement (le Sentinel) --}}
    <div id="infinite-scroll-sentinel" class="text-center py-5">
        <div class="spinner-border text-primary" role="status" id="loading-spinner" style="display: none;">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>
</div>

<script>
    let page = 1;
    let hasMorePages = true;
    let loading = false;

    // L'Intersection Observer détecte quand le spinner arrive à l'écran
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && hasMorePages && !loading) {
            loadMoreArticles();
        }
    }, { threshold: 0.5 });

    observer.observe(document.querySelector('#infinite-scroll-sentinel'));

    function loadMoreArticles() {
        loading = true;
        page++;
        document.querySelector('#loading-spinner').style.display = 'inline-block';

        // Appel AJAX vers la même route
        fetch(`?page=${page}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(html => {
            if (html.trim() === '') {
                hasMorePages = false;
                document.querySelector('#infinite-scroll-sentinel').innerHTML = '<p class="text-muted small">Vous avez atteint la fin de la collection.</p>';
            } else {
                document.querySelector('#articles-container').insertAdjacentHTML('beforeend', html);
                loading = false;
            }
            document.querySelector('#loading-spinner').style.display = 'none';
        })
        .catch(error => {
            console.error('Erreur:', error);
            loading = false;
        });
    }
</script>

<style>
    /* Tes styles restent identiques */
    .fw-800 { font-weight: 800; }
    .text-indigo-main { color: #4f46e5; }
    .transition-img { transition: transform 0.4s ease; }
    .article-item:hover .transition-img { transform: scale(1.05); }
    /* Animation d'apparition */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.article-item {
    animation: fadeInUp 0.5s ease backwards;
}

/* Optionnel : petit délai progressif pour les 12 premiers articles */
.article-item:nth-child(1) { animation-delay: 0.1s; }
.article-item:nth-child(2) { animation-delay: 0.15s; }
.article-item:nth-child(3) { animation-delay: 0.2s; }
/* ... etc */
</style>
@endsection