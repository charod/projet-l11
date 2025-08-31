@extends('layouts.app') {{-- Assurez-vous d'utiliser votre bon layout admin --}}

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4 text-center text-primary fw-bold">
        <i class="bi bi-shield-lock-fill me-2"></i> Vérifications KYC manuelles
    </h1>

    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-person-check-fill me-2"></i> Demandes en attente</h2>
        </div>
        <div class="card-body">
            @if($manualVerifications->isEmpty())
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i> Aucune demande de vérification manuelle en attente.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Utilisateur</th>
                                <th>Type de vérification</th>
                                <th>Date de soumission</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($manualVerifications as $verification)
                                <tr>
                                    <td>
                                        <a href="{{ route('users.show', $verification->user->id) }}" target="_blank">
                                            {{ $verification->user->name }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $verification->workflow_type }}</span>
                                    </td>
                                    <td>
                                        {{ $verification->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                       <button type="button" class="btn btn-sm btn-outline-info" 
    data-bs-toggle="modal" 
    data-bs-target="#kycDetailsModal" 
    data-front-path="{{ Storage::url($verification->document_front_path) }}"
    data-back-path="{{ Storage::url($verification->document_back_path) }}"
    data-selfie-path="{{ Storage::url($verification->selfie_with_document_path) }}"
    data-document-type="{{ $verification->document_type }}"
    data-user-name="{{ $verification->user->name }}">
    <i class="bi bi-file-earmark-text"></i> Détails
</button>
                                            
                                            <form action="{{ route('admin.kyc.approve', $verification->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Approuver">
                                                    <i class="bi bi-check-circle-fill"></i> Approuver
                                                </button>
                                            </form>
                                            
                                            <form action="{{ route('admin.kyc.reject', $verification->id) }}" method="POST">
                                                @csrf
                                               {{-- Dans votre boucle @foreach --}}
<button type="button" class="btn btn-sm btn-outline-danger" 
    data-bs-toggle="modal" 
    data-bs-target="#rejectModal" 
    data-kyc-id="{{ $verification->id }}">
    <i class="bi bi-x-circle-fill"></i> Rejeter
</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $manualVerifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="kycDetailsModal" tabindex="-1" aria-labelledby="kycDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="kycDetailsModalLabel">Documents de vérification pour <span id="modalUserName"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="kycDocumentContainer">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Raison du rejet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm" action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Veuillez spécifier la raison du rejet :</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Confirmer le rejet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')<script>
    const rejectModal = document.getElementById('rejectModal');
    rejectModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const kycId = button.getAttribute('data-kyc-id');
        const form = document.getElementById('rejectForm');
        // On met à jour l'action du formulaire avec l'ID du KYC
        form.action = `/admin/kyc/${kycId}/reject`; 
    });
document.addEventListener('DOMContentLoaded', function () {
    const kycDetailsModal = document.getElementById('kycDetailsModal');

    if (kycDetailsModal) {
        kycDetailsModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const frontPath = button.getAttribute('data-front-path');
            const backPath = button.getAttribute('data-back-path');
            const selfiePath = button.getAttribute('data-selfie-path');
            const documentType = button.getAttribute('data-document-type');
            const userName = button.getAttribute('data-user-name');
            
            const container = document.getElementById('kycDocumentContainer');
            document.getElementById('modalUserName').textContent = userName;
            container.innerHTML = ''; // Nettoyer le contenu précédent

            // Fonction pour créer une colonne d'image
            const createDocumentCol = (label, path) => {
                // Vérifier si le chemin existe et n'est pas "NULL"
                if (path && path !== 'null') {
                    const col = document.createElement('div');
                    col.className = 'col-md-4 mb-4';

                    const card = document.createElement('div');
                    card.className = 'card h-100';

                    const cardBody = document.createElement('div');
                    cardBody.className = 'card-body text-center';

                    const title = document.createElement('h6');
                    title.className = 'card-title fw-bold';
                    title.textContent = label;

                    const img = document.createElement('img');
                    img.src = path;
                    img.className = 'img-fluid rounded shadow-sm';
                    img.alt = label;

                    cardBody.appendChild(title);
                    cardBody.appendChild(img);
                    card.appendChild(cardBody);
                    col.appendChild(card);
                    container.appendChild(col);
                }
            };

            // Ajout des documents au conteneur
            createDocumentCol(`Pièce d'identité (${documentType}) - Recto`, frontPath);
            createDocumentCol(`Pièce d'identité (${documentType}) - Verso`, backPath);
            createDocumentCol('Selfie avec document', selfiePath);
            
            // Si aucun document n'est disponible
            if (container.innerHTML === '') {
                container.innerHTML = '<div class="col-12"><div class="alert alert-info">Aucun document n\'est disponible.</div></div>';
            }
        });
    }
});
</script>
@endpush