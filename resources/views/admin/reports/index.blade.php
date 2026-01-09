@extends('layouts.app2')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #f5f8fa;">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-lg border-0 rounded-lg mt-4" style="border-top: 4px solid #3498db;">
                <div class="card-header p-4" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                    <h1 class="h3 mb-0 text-center text-white">
                        <i class="bi bi-flag-fill me-2"></i> Gestion des Signalements
                    </h1>
                </div>
                <div class="card-body p-4">
                    {{-- Messages de session --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show animated-alert" role="alert" style="border-left: 4px solid #2ecc71;">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show animated-alert" role="alert" style="border-left: 4px solid #e74c3c;">
                            <i class="bi bi-x-circle-fill me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($reports->isEmpty())
                        <div class="alert alert-info text-center py-4 rounded-lg" role="alert" style="background-color: #e8f4fc; border-left: 4px solid #3498db;">
                            <h4 class="alert-heading" style="color: #3498db;">🎉 Aucun signalement en attente !</h4>
                            <p class="mb-0">Tout est calme pour le moment. Revenez plus tard pour voir les nouveaux rapports.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" style="border-radius: 8px; overflow: hidden;">
                                <thead style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white;">
                                    <tr>
                                        <th scope="col" class="text-center">ID</th>
                                        <th scope="col" class="text-center">Image</th>
                                        <th scope="col">Type / Annonce Signalée</th> {{-- AJUSTÉ --}}
                                        <th scope="col">Vendeur / Propriétaire</th> {{-- AJUSTÉ --}}
                                        <th scope="col">Raison</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Signalé par</th>
                                        <th scope="col" class="text-nowrap">Date</th>
                                        <th scope="col" class="text-center">Statut</th> {{-- AJOUTÉ --}}
                                        <th scope="col" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reports as $report)
                                        <tr style="{{ $loop->even ? 'background-color: #f8fafc;' : 'background-color: white;' }}">
                                            <td class="text-center fw-bold" style="color: #3498db;">{{ $report->id }}</td>
                                            <td class="text-center">
                                                @php
                                                    $target = $report->article ?? $report->echange;
                                                    $imageUrl = null;
                                                    if ($target && isset($target->photos) && $target->photos->isNotEmpty()) {
                                                        $imageUrl = $target->photos->first()->url;
                                                    }
                                                    // Si votre modèle Echange a une 'first_image' ou similaire
                                                    if ($target instanceof \App\Models\Echange && method_exists($target, 'first_image')) {
                                                        $imageUrl = $target->first_image;
                                                    }
                                                @endphp
                                                @if($imageUrl)
                                                    <img src="{{ $imageUrl }}" alt="{{ $target->name ?? 'Image Annonce' }}" class="article-thumb img-fluid rounded" style="border: 2px solid #e67e22;">
                                                @else
                                                    <i class="bi bi-image-fill text-muted fs-4" title="Pas d'image" style="color: #95a5a6 !important;"></i>
                                                @endif
                                            </td>
                                            <td>
                                                @if($report->article)
                                                    <span class="badge bg-info text-dark me-2">Article</span>
                                                    <a href="{{ route('articles.show', $report->article->id) }}" target="_blank" class="text-decoration-none fw-semibold" style="color: #3498db;">
                                                        {{ Str::limit($report->article->name ?? 'Article sans nom', 35) }} (#{{ $report->article->id }})
                                                        <i class="bi bi-box-arrow-up-right ms-1" style="color: #e67e22;"></i>
                                                    </a>
                                                @elseif($report->echange)
                                                    <span class="badge bg-primary me-2">Échange</span>
                                                    <a href="{{ route('echanges.show', $report->echange->id) }}" target="_blank" class="text-decoration-none fw-semibold" style="color: #3498db;">
                                                        {{ Str::limit($report->echange->name ?? 'Échange sans nom', 35) }} (#{{ $report->echange->id }})
                                                        <i class="bi bi-box-arrow-up-right ms-1" style="color: #e67e22;"></i>
                                                    </a>
                                                @else
                                                    <span class="badge" style="background-color: #e74c3c;"><i class="bi bi-exclamation-triangle-fill me-1"></i> Annonce Supprimée</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $owner = null;
                                                    if ($report->article && $report->article->user) {
                                                        $owner = $report->article->user;
                                                    } elseif ($report->echange && $report->echange->user) {
                                                        $owner = $report->echange->user;
                                                    }
                                                @endphp
                                                @if($owner)
                                                    <a href="{{ route('users.show', $owner->id) }}" target="_blank" class="text-decoration-none" style="color: #2c3e50;">
                                                        {{ $owner->name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">Inconnu / Supprimé</span>
                                                @endif
                                            </td>
                                            <td><span class="badge" style="background-color: #f39c12; color: white;">{{ str_replace('_', ' ', ucfirst($report->reason)) }}</span></td>
                                            <td>{{ Str::limit($report->description ?? 'Aucune description', 50) }}</td>
                                            <td>
                                                @if($report->user)
                                                    <a href="{{ route('users.show', $report->user->id) }}" target="_blank" class="text-decoration-none" style="color: #3498db;">
                                                        {{ $report->user->name }}
                                                    </a>
                                                @else
                                                    <span class="badge" style="background-color: #e74c3c;">Utilisateur Supprimé</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap" style="color: #7f8c8d;">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                                            <td> {{-- Colonne Statut --}}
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
                                            <td class="text-center">
                                                <div class="d-flex flex-column flex-md-row gap-2 justify-content-center align-items-center">
                                                    {{-- Bouton "Voir l'annonce" --}}
                                                    @if($report->article)
                                                        <a href="{{ route('articles.show', $report->article->id) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Voir l'article">
                                                            <i class="bi bi-eye"></i> Article
                                                        </a>
                                                    @elseif($report->echange)
                                                        <a href="{{ route('echanges.show', $report->echange->id) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Voir l'échange">
                                                            <i class="bi bi-eye"></i> Échange
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">N/A</span>
                                                    @endif

                                                    {{-- Bouton pour Supprimer le SIGNALEMENT --}}
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" title="Supprimer le signalement"
                                                        data-bs-toggle="modal" data-bs-target="#deleteReportModal"
                                                        data-report-id="{{ $report->id }}"
                                                        data-report-name="Signalement #{{ $report->id }}">
                                                        <i class="bi bi-trash"></i> Signalement
                                                    </button>

                                                    {{-- Boutons pour Supprimer L'ANNONCE SIGNALÉE (Article ou Échange) --}}
                                                    @if($report->article)
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            title="Supprimer définitivement l'Article"
                                                            data-bs-toggle="modal" data-bs-target="#deleteArticleModal"
                                                            data-report-id="{{ $report->id }}"
                                                            data-article-id="{{ $report->article->id }}"
                                                            data-article-name="{{ $report->article->name ?? 'Article sans nom' }}">
                                                            <i class="bi bi-x-circle"></i> Article
                                                        </button>
                                                    @elseif($report->echange)
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            title="Supprimer définitivement l'Échange"
                                                            data-bs-toggle="modal" data-bs-target="#deleteEchangeModal"
                                                            data-report-id="{{ $report->id }}"
                                                            data-echange-id="{{ $report->echange->id }}"
                                                            data-echange-name="{{ $report->echange->name ?? 'Échange sans nom' }}">
                                                            <i class="bi bi-x-circle"></i> Échange
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $reports->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteReportModal" tabindex="-1" aria-labelledby="deleteReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #e74c3c; color: white;">
                <h5 class="modal-title" id="deleteReportModalLabel"><i class="bi bi-trash me-2"></i> Confirmer la suppression du signalement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir <strong>supprimer définitivement</strong> le signalement <strong id="reportNameDelete"></strong> ?</p>
                <div class="alert alert-warning" role="alert" style="border-left: 4px solid #f39c12;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Cette action supprimera uniquement le signalement, l'annonce restera active.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #95a5a6; border: none;">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </button>
                <form id="deleteReportForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background-color: #e74c3c; color: white;">
                        <i class="bi bi-trash me-1"></i> Supprimer le signalement
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteArticleModal" tabindex="-1" aria-labelledby="deleteArticleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #e74c3c; color: white;">
                <h5 class="modal-title" id="deleteArticleModalLabel"><i class="bi bi-exclamation-triangle me-2"></i> Confirmer la suppression de l'article</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir <strong>supprimer définitivement</strong> l'article <strong id="articleNameDelete"></strong> ?</p>
                <div class="alert alert-warning" role="alert" style="border-left: 4px solid #f39c12;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Cette action supprimera également <u>tous les signalements associés</u> à cet article et est irréversible !
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #95a5a6; border: none;">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </button>
                <form id="deleteArticleForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background-color: #e74c3c; color: white;">
                        <i class="bi bi-trash me-1"></i> Supprimer l'article
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteEchangeModal" tabindex="-1" aria-labelledby="deleteEchangeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #e74c3c; color: white;">
                <h5 class="modal-title" id="deleteEchangeModalLabel"><i class="bi bi-exclamation-triangle me-2"></i> Confirmer la suppression de l'échange</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir <strong>supprimer définitivement</strong> l'échange <strong id="echangeNameDelete"></strong> ?</p>
                <div class="alert alert-warning" role="alert" style="border-left: 4px solid #f39c12;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Cette action supprimera également <u>tous les signalements associés</u> à cet échange et est irréversible !
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #95a5a6; border: none;">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </button>
                <form id="deleteEchangeForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background-color: #e74c3c; color: white;">
                        <i class="bi bi-trash me-1"></i> Supprimer l'échange
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    body {
        background-color: #f5f8fa;
    }
    .card {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    }
    .table {
        border-radius: 8px;
        overflow: hidden;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(52, 152, 219, 0.1) !important;
        transform: translateY(-1px);
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    .btn {
        font-weight: 500;
        transition: all 0.2s ease;
        border: none;
        border-radius: 6px;
        padding: 0.375rem 0.75rem;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .animated-alert {
        animation: fadeInDown 0.5s ease-out;
    }
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.7em;
        border-radius: 0.35rem;
        font-weight: 500;
    }
    .article-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .article-thumb:hover {
        transform: scale(1.1);
    }
    .pagination .page-item.active .page-link {
        background-color: #3498db;
        border-color: #3498db;
    }
    .pagination .page-link {
        color: #3498db;
    }
    .pagination .page-link:hover {
        color: #2980b9;
    }
    /* Styles spécifiques pour les modales */
    .modal-content {
        border-radius: 10px;
        overflow: hidden;
    }
    .modal-header {
        border-bottom: none;
    }
    .modal-footer {
        border-top: none;
        background-color: #f8f9fa;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Nouvelle modale pour supprimer un signalement seul
        const deleteReportModal = document.getElementById('deleteReportModal');
        deleteReportModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const reportId = button.getAttribute('data-report-id');
            const reportName = button.getAttribute('data-report-name');

            document.getElementById('reportNameDelete').textContent = reportName;
            document.getElementById('deleteReportForm').action = `{{ route('admin.reports.destroy', '') }}/${reportId}`;
        });

        // Modale pour supprimer l'article
        const deleteArticleModal = document.getElementById('deleteArticleModal');
        deleteArticleModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const articleId = button.getAttribute('data-article-id');
            const articleName = button.getAttribute('data-article-name');

            document.getElementById('articleNameDelete').textContent = articleName;
            document.getElementById('deleteArticleForm').action = `{{ route('admin.reports.deleteArticle', '') }}/${articleId}`;
        });

        // NOUVEAU: Modale pour supprimer l'échange
        const deleteEchangeModal = document.getElementById('deleteEchangeModal');
        deleteEchangeModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const echangeId = button.getAttribute('data-echange-id');
            const echangeName = button.getAttribute('data-echange-name');

            document.getElementById('echangeNameDelete').textContent = echangeName;
            document.getElementById('deleteEchangeForm').action = `{{ route('admin.reports.deleteEchange', '') }}/${echangeId}`;
        });

        // Animation des boutons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endpush