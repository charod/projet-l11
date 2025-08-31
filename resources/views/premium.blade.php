@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Activer une option Premium</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('premium.checkout') }}">
        @csrf

        <!-- Type -->
        <div class="mb-3">
            <label class="form-label">Type d'option</label>
            <select name="type" id="premiumType" class="form-select" required>
                <option value="">-- Choisir --</option>
                <option value="article">Un seul article</option>
                <option value="user">Tous mes articles</option>
            </select>
        </div>

        <!-- Sélection article -->
        <div class="mb-3" id="articleSelect" style="display:none;">
            <label class="form-label">Sélectionner l'article</label>
            <select name="article_id" class="form-select">
                <option value="">-- Choisir un article --</option>
                @foreach(Auth::user()->articles as $article)
                    <option value="{{ $article->id }}">{{ $article->title }}</option>
                @endforeach
            </select>
        </div>

        <!-- Option -->
        <div class="mb-3">
            <label class="form-label">Option</label>
            <select name="option" id="premiumOption" class="form-select" required>
                <option value="">-- Choisir --</option>
                <option value="featured">Mise en avant</option>
                <option value="urgent">Vente urgente</option>
                <option value="both">Mise en avant + Urgent</option>
            </select>
        </div>

        <!-- Durée -->
        <div class="mb-3">
            <label class="form-label">Durée (jours)</label>
            <input type="number" name="days" id="premiumDays" class="form-control" min="1" max="30" value="7" required>
        </div>

        <!-- Prix -->
        <div class="alert alert-info">
            <strong>Prix total : </strong> <span id="priceDisplay">0.00 €</span>
        </div>

        <!-- Bouton -->
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-credit-card"></i> Payer avec Stripe
        </button>
    </form>
</div>

<script>
    const prices = {
        article: { featured: 3, urgent: 2, both: 10 },
        user:    { featured: 5, urgent: 4, both: 15 }
    };

    const typeSelect = document.getElementById('premiumType');
    const optionSelect = document.getElementById('premiumOption');
    const daysInput = document.getElementById('premiumDays');
    const priceDisplay = document.getElementById('priceDisplay');
    const articleSelectDiv = document.getElementById('articleSelect');

    function updatePrice() {
        let type = typeSelect.value;
        let option = optionSelect.value;
        let days = parseInt(daysInput.value) || 0;

        if (type && option && days > 0) {
            let basePrice = prices[type][option];
            let total = basePrice * days;
            priceDisplay.textContent = total.toFixed(2) + " €";
        } else {
            priceDisplay.textContent = "0.00 €";
        }
    }

    typeSelect.addEventListener('change', function() {
        articleSelectDiv.style.display = (this.value === 'article') ? 'block' : 'none';
        updatePrice();
    });
    optionSelect.addEventListener('change', updatePrice);
    daysInput.addEventListener('input', updatePrice);
</script>
@endsection
