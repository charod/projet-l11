@extends('layouts.app2') {{-- Assurez-vous que cela correspond à votre layout principal --}}

@section('content')
<div class="container my-4">
    <h1 class="mb-4">Mes alertes de recherche activées</h1>

    @if ($searchAlerts->isEmpty())
        <div class="alert alert-info" role="alert">
            Vous n'avez aucune alerte de recherche active pour le moment.
            <a href="{{ route('articles.index') }}" class="alert-link">Commencez une recherche</a> ou <button type="button" class="btn btn-link p-0 align-baseline" data-bs-toggle="modal" data-bs-target="#createSearchAlertModal">créez une nouvelle alerte</button>!
        </div>
    @else
        <div class="list-group">
            @foreach ($searchAlerts as $alert)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Recherche :</strong> "{{ $alert->search_query }}"
                        <br>
                        <small class="text-muted">Créée le {{ $alert->created_at->format('d/m/Y H:i') }}</small>
                        @if ($alert->notified)
                            <br><small class="text-success"><i class="fas fa-check-circle"></i> Notifié pour un article le {{ $alert->notified_at->format('d/m/Y H:i') }}</small>
                        @endif
                    </div>
                    <div>
                        {{-- Bouton pour se désabonner (modifié pour ouvrir un modal) --}}
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#confirmDeleteModal"
                                data-alert-id="{{ $alert->id }}"
                                data-alert-query="{{ $alert->search_query }}"> {{-- Ajouté pour afficher la requête dans le modal --}}
                            <i class="fas fa-trash-alt"></i> Désactiver
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $searchAlerts->links() }}
        </div>
    @endif

</div>
@include('articles/partials/create_search_alert_modal')
@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var confirmDeleteModal = document.getElementById('confirmDeleteModal');
        confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
            // Bouton qui a déclenché le modal
            var button = event.relatedTarget;
            // Extraire les infos de l'alerte des attributs data-*
            var alertId = button.getAttribute('data-alert-id');
            var alertQuery = button.getAttribute('data-alert-query');

            // Mettre à jour l'action du formulaire du modal
            var form = confirmDeleteModal.querySelector('#deleteSearchAlertForm');
            form.action = '/search/alerts/' + alertId; // Assurez-vous que l'URL correspond à votre route DELETE

            // Mettre à jour le texte du modal
            var modalBody = confirmDeleteModal.querySelector('.modal-body p');
            modalBody.innerHTML = 'Êtes-vous sûr de vouloir désactiver l\'alerte pour la recherche : "<strong>' + alertQuery + '</strong>" ?';
        });
    });
</script>
@endpush