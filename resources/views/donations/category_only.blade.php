@extends('layouts.app2')

@section('content')
<div class="container py-4">
    {{-- En-tête avec bouton + rotatif --}}
    <div class="d-flex align-items-center mb-5 justify-content-between border-bottom pb-3">
        <div>
            <h2 class="fw-800 text-indigo-night mb-0">Dons : {{ $category->name }}</h2>
            <p class="text-muted small mb-0">Tout est gratuit, servez-vous !</p>
        </div>
        
       
    </div>

    <div class="row g-3 g-md-4" id="donations-container">
        @include('donations.partials.load_more')
    </div>

    {{-- Sentinel pour le scroll --}}
    <div id="scroll-sentinel" class="text-center py-5">
        <div class="spinner-border text-success" role="status" id="loading-spinner" style="display: none;">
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
                document.querySelector('#scroll-sentinel').innerHTML = '<p class="text-muted small">C\'est tout pour le moment !</p>';
            } else {
                document.querySelector('#donations-container').insertAdjacentHTML('beforeend', data);
                loading = false;
            }
            document.querySelector('#loading-spinner').style.display = 'none';
        });
    }
</script>

<style>
    .fw-800 { font-weight: 800; }
    .text-indigo-night { color: #1e1b4b; }
    
    /* Animation du bouton + Indigo */
    .btn-plus-rotate {
        width: 42px;
        height: 42px;
        background-color: #4f46e5;
        color: white !important;
        border-radius: 50%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-plus-rotate i { font-size: 1.8rem; transition: transform 0.4s ease-in-out; }
    .btn-plus-rotate:hover {
        background-color: #4338ca;
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    .btn-plus-rotate:hover i { transform: rotate(90deg); }

    /* Animation d'entrée des cartes */
    .donation-item { animation: fadeInUp 0.5s ease both; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection