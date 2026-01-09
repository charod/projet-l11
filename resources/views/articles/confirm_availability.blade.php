@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Confirmer la disponibilité de l'article</h4>
        </div>
        <div class="card-body">
            <p>Confirmez que l'article <strong>{{ $article->name }}</strong> est disponible et prêt à être expédié.</p>

            <form id="confirmAvailabilityForm" method="POST" action="{{ route('articles.confirm_availability.post', ['article' => $article->id]) }}">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i> Confirmer disponibilité
                </button>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary ms-2">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('confirmAvailabilityForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const button = this.querySelector('button[type="submit"]');
    button.disabled = true;
    button.innerHTML = '<i class="bi bi-hourglass me-2"></i> Traitement...';

    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.label_url 
                ? data.label_url 
                : `/shippings/${data.shipping_id}/label`;
        } else {
            alert(data.message);
            button.disabled = false;
            button.innerHTML = '<i class="bi bi-check-circle me-2"></i> Confirmer disponibilité';
        }
    })
    .catch(error => {
        console.error(error);
        alert('Erreur réseau');
        button.disabled = false;
        button.innerHTML = '<i class="bi bi-check-circle me-2"></i> Confirmer disponibilité';
    });
});
</script>
@endsection