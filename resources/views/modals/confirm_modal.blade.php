<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-2xl border-0">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold" id="confirmModalTitle">Action Requise</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-3"></i>
                <p id="confirmModalBody" class="lead">Voulez-vous confirmer cette action ?</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                {{-- Ce formulaire est mis à jour en JavaScript avec l'URL de l'action --}}
                <form id="confirmForm" method="POST">
                    @csrf
                    {{-- Le bouton de confirmation est mis à jour dynamiquement pour changer de texte et de couleur --}}
                    <button type="submit" class="btn btn-success" id="confirmSubmitBtn">Confirmer</button>
                </form>
            </div>
        </div>
    </div>
</div>