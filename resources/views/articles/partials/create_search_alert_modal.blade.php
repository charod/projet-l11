
<div class="modal fade" id="createSearchAlertModal" tabindex="-1" aria-labelledby="createSearchAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSearchAlertModalLabel">Créer une alerte de recherche</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('search.subscribe') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @auth
                        <p>Entrez le mot-clé ou la phrase pour laquelle vous souhaitez recevoir une notification lorsqu'un nouvel article correspondant sera disponible.</p>
                        <div class="mb-3">
                            <label for="searchQueryInput" class="form-label">Votre recherche :</label>
                            <input type="text" class="form-control" id="searchQueryInput" name="search_query" placeholder="Ex: iPhone 13, Guitare Fender, etc." required minlength="3" maxlength="255">
                            <div class="form-text">Soyez aussi précis que possible pour de meilleurs résultats.</div>
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-1"></i> Vous devez être <a href="{{ route('login') }}">connecté</a> pour créer des alertes de recherche.
                        </div>
                    @endauth
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    @auth
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-bell me-1"></i> M'alerter
                        </button>
                    @endauth
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Modal de confirmation de suppression d'alerte --}}
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmer la désactivation de l'alerte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Le texte sera rempli par JavaScript --}}
                <p></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteSearchAlertForm" action="" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Désactiver</button>
                </form>
            </div>
        </div>
    </div>
</div>
