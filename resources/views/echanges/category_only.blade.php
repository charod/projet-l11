@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-5 justify-content-between">
        <div>
            <h2 class="fw-800 text-indigo-night mb-0">Explorer les Échanges</h2>
            <p class="text-muted small mb-0">{{ $category->name }}</p>
        </div>
        <span class="badge bg-soft-indigo px-3 py-2 rounded-pill fw-700 border border-indigo-subtle">
            {{ $echanges->total() }} annonces de troc
        </span>
    </div>

    <div class="row row-cols-2 row-cols-lg-4 g-4" id="echanges-container">
        @include('echanges.partials.load_more')
    </div>

    <div id="scroll-sentinel" class="text-center py-5">
        <div class="spinner-border text-warning" role="status" id="loading-spinner" style="display: none;">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>
</div>

<script>
    let page = 1;
    let loading = false;
    let hasMore = true;

    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && !loading && hasMore) {
            loadMore();
        }
    }, { threshold: 0.5 });

    observer.observe(document.querySelector('#scroll-sentinel'));

    function loadMore() {
        loading = true;
        page++;
        document.querySelector('#loading-spinner').style.display = 'inline-block';

        fetch(`?page=${page}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim().length === 0) {
                hasMore = false;
                document.querySelector('#scroll-sentinel').innerHTML = '<p class="text-muted">Fin des échanges pour cette catégorie.</p>';
            } else {
                document.querySelector('#echanges-container').insertAdjacentHTML('beforeend', data);
                loading = false;
            }
            document.querySelector('#loading-spinner').style.display = 'none';
        })
        .catch(() => { loading = false; });
    }
</script>

<style>
    .fw-800 { font-weight: 800; }
    .text-indigo-night { color: #1e1b4b; }
    .bg-soft-indigo { background: #f5f7ff; color: #4f46e5; }
    .clickable-card { cursor: pointer; }
    .transition-img { transition: transform 0.4s ease; }
    .echange-item:hover .transition-img { transform: scale(1.08); }
    
    .echange-item { animation: fadeIn 0.5s ease both; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection