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
                                        <th scope="col">Article Signalé</th>
                                        <th scope="col">Vendeur</th>
                                        <th scope="col">Raison</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Signalé par</th>
                                        <th scope="col" class="text-nowrap">Date</th>
                                        <th scope="col" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reports as $report)
                                        <tr style="{{ $loop->even ? 'background-color: #f8fafc;' : 'background-color: white;' }}">
                                            <td class="text-center fw-bold" style="color: #3498db;">{{ $report->id }}</td>
                                            <td class="text-center">
                                                @if($report->article)
                                                    <img src="{{ $report->article->first_image }}" alt="{{ $report->article->name ?? 'Image Article' }}" class="article-thumb img-fluid rounded" style="border: 2px solid #e67e22;">
                                                @else
                                                    <i class="bi bi-image-fill text-muted fs-4" title="Pas d'image" style="color: #95a5a6 !important;"></i>
                                                @endif
                                            </td>
                                            <td>
                                                @if($report->article)
                                                    <a href="{{ route('articles.show', $report->article->id) }}" target="_blank" class="text-decoration-none fw-semibold" style="color: #3498db;">
                                                        {{ Str::limit($report->article->name, 35) }} (#{{ $report->article->id }})
                                                        <i class="bi bi-box-arrow-up-right ms-1" style="color: #e67e22;"></i>
                                                    </a>
                                                @else
                                                    <span class="badge" style="background-color: #e74c3c;"><i class="bi bi-exclamation-triangle-fill me-1"></i> Article Supprimé</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($report->article && $report->article->user)
                                                    <a href="{{ route('users.show', $report->article->user->id) }}" target="_blank" class="text-decoration-none" style="color: #2c3e50;">
                                                        {{ $report->article->user->name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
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
                                            <td>
                                                <div class="d-flex flex-column flex-md-row gap-2 justify-content-center">
                                                    {{-- Bouton pour supprimer l'article --}}
                                                    @if($report->article)
                                                        <button type="button" class="btn btn-sm w-100" style="background-color: #e74c3c; color: white;" 
                                                                title="Supprimer l'article et ses signalements"
                                                                data-bs-toggle="modal" data-bs-target="#deleteArticleModal"
                                                                data-report-id="{{ $report->id }}"
                                                                data-article-id="{{ $report->article->id }}"
                                                                data-article-name="{{ $report->article->name }}">
                                                            <i class="bi bi-trash"></i> Article
                                                        </button>
                                                    @endif

                                                    {{-- Bouton pour archiver le signalement seul --}}
                                                    <button type="button" class="btn btn-sm w-100" style="background-color: #3498db; color: white;" 
                                                            title="Marquer le signalement comme traité"
                                                            data-bs-toggle="modal" data-bs-target="#markAsTreatedModal"
                                                            data-report-id="{{ $report->id }}"
                                                            data-article-name="{{ $report->article->name ?? 'Article supprimé' }}">
                                                        <i class="bi bi-check-circle"></i> Traité
                                                    </button>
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

<!-- Modal pour marquer comme traité -->
<div class="modal fade" id="markAsTreatedModal" tabindex="-1" aria-labelledby="markAsTreatedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #3498db; color: white;">
                <h5 class="modal-title" id="markAsTreatedModalLabel"><i class="bi bi-check-circle me-2"></i> Confirmer le traitement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir marquer ce signalement comme <strong>traité</strong> ?</p>
                <p class="mb-0">L'article <strong id="articleNameTreated"></strong> ne sera <u>pas supprimé</u>.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #95a5a6; border: none;">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </button>
                <form id="markAsTreatedForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background-color: #3498db; color: white;">
                        <i class="bi bi-check-circle me-1"></i> Confirmer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour supprimer l'article -->
<div class="modal fade" id="deleteArticleModal" tabindex="-1" aria-labelledby="deleteArticleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #e74c3c; color: white;">
                <h5 class="modal-title" id="deleteArticleModalLabel"><i class="bi bi-exclamation-triangle me-2"></i> Confirmer la suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir <strong>supprimer définitivement</strong> l'article <strong id="articleNameDelete"></strong> ?</p>
                <div class="alert alert-warning" role="alert" style="border-left: 4px solid #f39c12;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Cette action supprimera également <u>tous les signalements associés</u> et est irréversible !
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
                        <i class="bi bi-trash me-1"></i> Supprimer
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
    // Gestion des modales
    document.addEventListener('DOMContentLoaded', function() {
        // Modal pour marquer comme traité
        const markAsTreatedModal = document.getElementById('markAsTreatedModal');
        markAsTreatedModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const reportId = button.getAttribute('data-report-id');
            const articleName = button.getAttribute('data-article-name');
            
            document.getElementById('articleNameTreated').textContent = articleName;
            document.getElementById('markAsTreatedForm').action = `/admin/reports/${reportId}`;
        });
        
        // Modal pour supprimer l'article
   const deleteArticleModal = document.getElementById('deleteArticleModal');
    deleteArticleModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const articleId = button.getAttribute('data-article-id');
        const articleName = button.getAttribute('data-article-name');
        
        document.getElementById('articleNameDelete').textContent = articleName;
        document.getElementById('deleteArticleForm').action = `/admin/articles/${articleId}/delete`;
        
        // Alternative plus propre avec les routes nommées :
        // document.getElementById('deleteArticleForm').action = "{{ route('admin.articles.delete', '') }}/" + articleId;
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