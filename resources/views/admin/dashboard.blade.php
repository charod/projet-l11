@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4 text-center text-primary fw-bold">
        <i class="bi bi-shield-lock-fill me-2"></i> Tableau de bord Admin
    </h1>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-info-subtle">
                <div class="card-body">
                    <h5 class="card-title text-info"><i class="bi bi-people me-2"></i> Total Utilisateurs</h5>
                    <p class="card-text fs-2 fw-bold">{{ $users->total() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-warning-subtle">
                <div class="card-body">
                    <h5 class="card-title text-warning"><i class="bi bi-flag-fill me-2"></i> Signalements Actifs</h5>
                    <p class="card-text fs-2 fw-bold">{{ $reports->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-danger-subtle">
                <div class="card-body">
                    <h5 class="card-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Litiges à traiter</h5>
                    <p class="card-text fs-2 fw-bold">{{ $disputes->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-success-subtle">
                <div class="card-body">
                    <h5 class="card-title text-success"><i class="bi bi-chat-dots me-2"></i> Conversations</h5>
                    <p class="card-text fs-2 fw-bold">{{ $conversations->total() }}</p>
                </div>
            </div>
        </div>
          {{-- Nouvelle carte pour les requêtes d'aide --}}
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-secondary-subtle">
                <div class="card-body">
                    <h5 class="card-title text-secondary"><i class="bi bi-question-circle me-2"></i> Requêtes en attente</h5>
                    <p class="card-text fs-2 fw-bold">{{ $pendingHelpRequests->count() }}</p>
                    <a href="{{ route('admin.help_requests.index') }}" class="btn btn-sm btn-secondary mt-2">
                        Gérer les requêtes <i class="bi bi-arrow-right-circle ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
          <div class="col-md-3">
    <div class="card shadow-sm h-100 border-0 bg-primary-subtle">
        <div class="card-body">
            <h5 class="card-title text-primary"><i class="bi bi-person-check-fill me-2"></i> KYC en attente</h5>
            <p class="card-text fs-2 fw-bold">{{ $pendingKycCount }}</p>
            <a href="{{ route('admin.kyc.index') }}" class="btn btn-sm btn-primary mt-2">
                Gérer les vérifications <i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>
    </div>
</div>
    </div>
  
    </div> 


    {{-- Section des litiges avec demande d'intervention --}}
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-exclamation-octagon-fill me-2"></i> Litiges avec demande d'intervention</h2>
            <a href="{{ route('admin.disputes.index') }}" class="btn btn-sm btn-light fw-bold">
                Voir tout <i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>
        <div class="card-body">
            @if($disputes->isEmpty())
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i> Aucun litige en attente d'intervention.
                </div>
            @else
                <div class="table-responsive">
                <table class="table table-hover align-middle">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Acheteur</th>
                <th>Vendeur</th>
                <th>Statut</th>
                <th>Date de création</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($disputes as $dispute)
            <tr>
                <td>{{ $dispute->id }}</td>
                <td>{{ $dispute->user->name ?? 'N/A' }}</td>
                <td>{{ $dispute->seller->name ?? 'N/A' }}</td>
                <td>
                    <span class="badge text-bg-danger">{{ $dispute->status }}</span>
                </td>
                <td>{{ $dispute->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-center">
                    <a href="{{ route('disputes.show', $dispute->id) }}" 
                       class="btn btn-sm btn-outline-danger" 
                       title="Voir les détails">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.disputes.index') }}" 
                       class="btn btn-sm btn-light fw-bold"
                       title="Trancher le litige">
                        <i class="bi bi-balance-scale"></i>
                    ⚖️
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
                </div>
            @endif
        </div>
    </div>
    {{-- Nouvelle section pour les requêtes d'aide en attente --}}
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-question-circle me-2"></i> Requêtes d'Aide en attente</h2>
            <a href="{{ route('admin.help_requests.index') }}" class="btn btn-sm btn-light fw-bold">
                Voir tout <i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>
        <div class="card-body">
            @if($pendingHelpRequests->isEmpty())
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i> Aucune requête d'aide en attente.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th>ID</th>
                                <th>Sujet</th>
                                <th>Email</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingHelpRequests as $helpRequest)
                            <tr>
                                <td>{{ $helpRequest->id }}</td>
                                <td>{{ Str::limit($helpRequest->subject, 50) }}</td>
                                <td>{{ $helpRequest->email }}</td>
                                <td>
                                    <span class="badge text-bg-warning">En attente</span>
                                </td>
                                <td>{{ $helpRequest->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.help_requests.show', $helpRequest->id) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Voir et répondre">
                                        <i class="bi bi-reply-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    {{-- Sections existantes (Gestion des utilisateurs, Signalements, Conversations) --}}
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-people me-2"></i> Gestion des Utilisateurs</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Profil</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Admin</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>
                                <span class="badge text-bg-secondary">{{ $user->profile_type }}</span>
                            </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->is_admin)
                                <span class="badge text-bg-primary">Oui</span>
                                @else
                                <span class="badge text-bg-secondary">Non</span>
                                @endif
                            </td>
                            <td>
                                @if($user->restricted_until && now()->lessThan($user->restricted_until))
                                    <span class="badge text-bg-danger">Restreint</span>
                                @else
                                    <span class="badge text-bg-success">Actif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-info" title="Voir le profil">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @if($user->restricted_until && now()->lessThan($user->restricted_until))
                                        <button type="button" class="btn btn-sm btn-outline-success unrestrict-btn"
                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#unrestrictModal"
                                            title="Lever la restriction">
                                            <i class="bi bi-unlock"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-warning restrict-btn"
                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#restrictModal"
                                            title="Restreindre l'utilisateur">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteUserModal"
                                        data-user-id="{{ $user->id }}"
                                        data-user-name="{{ $user->name }}"
                                        title="Supprimer l'utilisateur">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
  <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-flag-fill me-2"></i> Signalements</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID Rapport</th> {{-- Renommé pour clarté --}}
                            <th>Type Annonce</th> {{-- Renommé pour clarté --}}
                            <th>Annonce Signalée</th>
                            <th>Signalé par</th>
                            <th>Vendeur / Propriétaire</th> {{-- NOUVELLE COLONNE --}}
                            <th>Raison</th>
                            <th>Description</th>
                            <th>Date Signalement</th> {{-- Renommé pour clarté --}}
                            <th>Statut</th>
                            <th>Actions</th> {{-- Intitulé ajusté --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                        <tr>
                            <td>{{ $report->id }}</td>
                            <td>
                                @if($report->article_id) 
                                    <span class="badge bg-info text-dark">Article</span> 
                                @endif
                                @if($report->echange_id) 
                                    <span class="badge bg-primary">Échange</span> 
                                @endif
                            </td>
                            <td>
                                @if($report->article)
                                    <a href="{{ route('articles.show', $report->article->id) }}" target="_blank" class="text-decoration-none text-primary">
                                        {{ Str::limit($report->article->name ?? 'Article sans nom', 30) }}
                                    </a>
                                @elseif($report->echange)
                                    <a href="{{ route('echanges.show', $report->echange->id) }}" target="_blank" class="text-decoration-none text-primary">
                                        {{ Str::limit($report->echange->name ?? 'Échange sans nom', 30) }} 
                                    </a>
                                @else
                                    <span class="text-muted">Annonce Supprimée</span>
                                @endif
                            </td>
                            <td>{{ $report->user ? $report->user->name : 'Utilisateur Supprimé' }}</td>
                            <td>{{-- NOUVELLE COLONNE 'Vendeur / Propriétaire' --}}
                                @if($report->article && $report->article->user)
                                    <a href="{{ route('users.show', $report->article->user->id) }}" target="_blank" class="text-decoration-none text-info">
                                        {{ $report->article->user->name }}
                                    </a>
                                @elseif($report->echange && $report->echange->user) {{-- Assurez-vous que l'échange a aussi un user --}}
                                    <a href="{{ route('users.show', $report->echange->user->id) }}" target="_blank" class="text-decoration-none text-info">
                                        {{ $report->echange->user->name }}
                                    </a>
                                @else
                                    <span class="text-muted">Inconnu / Supprimé</span>
                                @endif
                            </td>
                            <td>{{ $report->reason }}</td>
                            <td>{{ Str::limit($report->description, 50) }}</td>
                            <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.reports.updateStatus', $report) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm {{ 
                                        $report->status === 'pending' ? 'bg-warning' : 
                                        ($report->status === 'in_review' ? 'bg-info text-white' :
                                        ($report->status === 'resolved' ? 'bg-success text-white' : 
                                        ($report->status === 'dismissed' ? 'bg-secondary text-white' : 
                                        ($report->status === 'action_taken' ? 'bg-danger text-white' : 
                                        '')))) 
                                    }}" onchange="this.form.submit()">
                                        @foreach([
                                            'pending' => 'En Attente', 
                                            'in_review' => 'En Examen', 
                                            'resolved' => 'Résolu', 
                                            'dismissed' => 'Rejeté', 
                                            'action_taken' => 'Action Prise'
                                        ] as $statusValue => $statusLabel)
                                            <option value="{{ $statusValue }}" {{ $report->status === $statusValue ? 'selected' : '' }}>
                                                {{ $statusLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                           <td> {{-- Colonne Actions --}}
                                <div class="d-flex justify-content-center gap-2"> {{-- Conteneur Flexbox pour les boutons --}}
                                    {{-- Bouton pour Voir le rapport (ou détails) --}}
                                    {{-- Si vous avez une page `show` pour un rapport, utilisez-la.
                                         Sinon, le lien vers `index` avec un ID peut être pour filtrer/mettre en avant un rapport. --}}
                                    <a href="{{ route('admin.reports.index', ['report_id' => $report->id]) }}" class="btn btn-sm btn-outline-info" title="Voir les détails du rapport">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Bouton pour Supprimer le SIGNALEMENT --}}
                                    <form action="{{ route('admin.reports.destroy', $report) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce signalement ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Supprimer le signalement">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    {{-- Boutons pour Supprimer L'ANNONCE SIGNALÉE --}}
                                    @if($report->article)
                                        <form action="{{ route('admin.reports.deleteArticle', $report->article) }}" method="POST" class="d-inline" onsubmit="return confirm('ATTENTION : Êtes-vous sûr de vouloir SUPPRIMER DÉFINITIVEMENT cet article et marquer les signalements comme traités ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer définitivement l'Article">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @elseif($report->echange)
                                        <form action="{{ route('admin.reports.deleteEchange', $report->echange) }}" method="POST" class="d-inline" onsubmit="return confirm('ATTENTION : Êtes-vous sûr de vouloir SUPPRIMER DÉFINITIVEMENT cet échange et marquer les signalements comme traités ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer définitivement l'Échange">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div> {{-- Fin du d-flex --}}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">Aucun signalement trouvé.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $reports->links() }}
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-chat-dots-fill me-2"></i> Conversations</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Participant 1</th>
                            <th>Participant 2</th>
                            <th>Article</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($conversations as $conversation)
                        <tr>
                            <td>{{ $conversation->id }}</td>
                            <td>{{ $conversation->userOne->name ?? 'N/A' }}</td>
                            <td>{{ $conversation->userTwo->name ?? 'N/A' }}</td>
                            <td>{{ $conversation->article->name ?? 'N/A' }}</td>
                            <td class="text-center">
                                <a href="{{ route('messages.show_conversation', $conversation->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-chat-text me-1"></i> Voir
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $conversations->links() }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="restrictModal" tabindex="-1" aria-labelledby="restrictModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="restrictForm">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="restrictModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmer la restriction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment restreindre l'utilisateur <strong id="restrictUserName"></strong> pour une période de 7 jours ?</p>
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-info-circle me-2"></i> L'utilisateur ne pourra plus publier d'articles ni envoyer de messages.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-lock me-1"></i> Restreindre</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="deleteArticleModal" tabindex="-1" aria-labelledby="deleteArticleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteArticleModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmer la suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir <strong>supprimer définitivement</strong> l'article <strong id="articleNameDelete"></strong> ?</p>
                <div class="alert alert-warning" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> Cette action supprimera également <u>tous les signalements associés</u> et est irréversible.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                <form id="deleteArticleForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="markAsTreatedModal" tabindex="-1" aria-labelledby="markAsTreatedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="markAsTreatedModalLabel"><i class="bi bi-check-circle-fill me-2"></i> Confirmer le traitement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir marquer ce signalement comme <strong>traité</strong> ?</p>
                <p class="mb-0">L'article <strong id="articleNameTreated"></strong> ne sera <u>pas supprimé</u> par cette action.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                <form id="markAsTreatedForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i> Confirmer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="deleteUserForm" action="">
            @csrf
            @method('DELETE')
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteUserModalLabel"><i class="bi bi-person-x-fill me-2"></i> Supprimer l'utilisateur</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment supprimer l'utilisateur <strong id="userNameToDelete"></strong> ?</p>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Cette action est irréversible et supprimera toutes les données de l'utilisateur !
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Supprimer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="unrestrictModal" tabindex="-1" aria-labelledby="unrestrictModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="unrestrictForm">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="unrestrictModalLabel"><i class="bi bi-check-circle-fill me-2"></i> Lever la restriction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment lever la restriction pour <strong id="unrestrictUserName"></strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-unlock me-1"></i> Confirmer</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> 
document.addEventListener('DOMContentLoaded', function () {
    // Événement pour la modale de restriction
    const restrictModal = document.getElementById('restrictModal');
    if (restrictModal) {
        restrictModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');
            const restrictForm = document.getElementById('restrictForm');
            
            document.getElementById('restrictUserName').textContent = userName;
            restrictForm.action = `/admin/users/${userId}/restrict`;
        });
    }

    // Événement pour la modale de levée de restriction
    const unrestrictModal = document.getElementById('unrestrictModal');
    if (unrestrictModal) {
        unrestrictModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');
            const unrestrictForm = document.getElementById('unrestrictForm');
            
            document.getElementById('unrestrictUserName').textContent = userName;
            unrestrictForm.action = `/admin/users/${userId}/unrestrict`;
        });
    }

    // Événement pour la modale de suppression d'utilisateur
    const deleteUserModal = document.getElementById('deleteUserModal');
    if (deleteUserModal) {
        deleteUserModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');
            const deleteUserForm = document.getElementById('deleteUserForm');
            
            document.getElementById('userNameToDelete').textContent = userName;
            deleteUserForm.action = `/admin/users/${userId}/delete`;
        });
    }

    // Événement pour la modale de suppression d'article
    const deleteArticleModal = document.getElementById('deleteArticleModal');
    if (deleteArticleModal) {
        deleteArticleModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const articleId = button.getAttribute('data-article-id');
            const articleName = button.getAttribute('data-article-name');
            const deleteArticleForm = document.getElementById('deleteArticleForm');
            
            document.getElementById('articleNameDelete').textContent = articleName;
            deleteArticleForm.action = `/admin/articles/${articleId}`;
        });
    }

    // Événement pour la modale "Marquer comme traité"
    const markAsTreatedModal = document.getElementById('markAsTreatedModal');
    if (markAsTreatedModal) {
        markAsTreatedModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const reportId = button.getAttribute('data-report-id');
            const articleName = button.getAttribute('data-article-name');
            const markAsTreatedForm = document.getElementById('markAsTreatedForm');
            
            document.getElementById('articleNameTreated').textContent = articleName;
            markAsTreatedForm.action = `/admin/reports/${reportId}/treat`;
        });
    }
});
</script>
@endpush

@push('styles')
<style>
.article-thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border: 2px solid #e67e22;
}

.table-responsive {
    border-radius: 0.5rem;
}

.card-header.bg-primary, .card-header.bg-warning, .card-header.bg-info {
    border-radius: 0.5rem 0.5rem 0 0;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.05);
}

.dropdown-item i {
    width: 20px;
}
</style>
@endpush