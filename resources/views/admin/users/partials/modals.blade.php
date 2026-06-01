<div class="modal fade" id="restrictModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="restrictForm">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill me-2"></i> Restreindre l'accès</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous restreindre <strong id="restrictUserName"></strong> pour 7 jours ?</p>
                    <div class="alert alert-warning small">
                        <i class="bi bi-info-circle me-1"></i> L'utilisateur ne pourra plus publier ni envoyer de messages.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Confirmer la restriction</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="unrestrictModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="unrestrictForm">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-unlock-fill me-2"></i> Lever la restriction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Souhaitez-vous restaurer les accès complets pour <strong id="unrestrictUserName"></strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Confirmer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="banModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="banForm">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="bi bi-slash-circle me-2"></i> Bannir définitivement</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Confirmer le bannissement de <strong id="banUserName"></strong> ?</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Motifs fréquents :</label>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button type="button" class="btn btn-sm btn-outline-secondary reason-suggestion">Arnaque / Scam</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary reason-suggestion">Comportement toxique</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary reason-suggestion">Contenu inapproprié</button>
                        </div>
                        <input type="text" name="banned_reason" id="banned_reason_input" class="form-control" placeholder="Motif du bannissement" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Bannir l'utilisateur</button>
                </div>
            </div>
        </form>
    </div>
</div>