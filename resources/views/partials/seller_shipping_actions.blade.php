@php
    // $shipping est passé au partial
    $article = $shipping->order->article; // Assurez-vous d'avoir ces relations inverses
@endphp

<div class="alert alert-info w-100 mb-3">
    <i class="bi bi-box-seam me-2"></i> **Expédition via {{ strtoupper($shipping->provider ?? 'Transporteur') }}.**
    L'article a été confirmé disponible.
</div>

{{-- Afficher le bon de livraison si généré (Logique Mondial Relay) --}}
@if ($shipping->status === 'generated' && $shipping->label_url)
    <div class="alert alert-warning w-100 mb-3">
        <i class="bi bi-printer me-2"></i> Article à expédier. Imprimez le bon de livraison.
    </div>
    <a href="{{ route('shipping.label.download', $shipping) }}" target="_blank" class="btn btn-primary btn-lg mb-4">
        <i class="bi bi-file-earmark-pdf me-2"></i> Télécharger le bon de livraison
    </a>
@elseif ($shipping->status === 'shipped')
    <div class="alert alert-success w-100 mb-3">
        <i class="bi bi-box-check me-2"></i> Colis envoyé. En attente de la réception par l'acheteur.
    </div>
@else
    {{-- Cas en attente de génération ou autre statut --}}
    <div class="alert alert-warning w-100 mb-3">
        <i class="bi bi-hourglass me-2"></i> Statut de l'expédition : {{ strtoupper($shipping->status) }}.
    </div>
@endif

{{-- Formulaire pour confirmer la livraison par le vendeur (après l'envoi et réception du code) --}}
<form method="POST" action="{{ route('articles.confirm_delivery', $article->id) }}" class="w-100">
    @csrf
    <div class="mb-3">
        <label for="code" class="form-label">Code de validation reçu de l'acheteur</label>
        <input type="text" name="code" class="form-control" required placeholder="Saisir le code ici">
    </div>
    <button type="submit" class="btn btn-success btn-lg w-100">
        <i class="bi bi-hand-thumbs-up me-2"></i> Confirmer la livraison (Code Acheteur)
    </button>
</form>