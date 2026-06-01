@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ url()->current() }}" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 filter-btn {{ !request('status') ? 'active btn-primary text-white' : '' }}">
        Tous
    </a>
    <a href="{{ url()->current() }}?status=active" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 filter-btn {{ request('status') == 'active' ? 'active btn-primary text-white' : '' }}">
        Actifs
    </a>
    <a href="{{ url()->current() }}?status=restricted" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 filter-btn {{ request('status') == 'restricted' ? 'active btn-primary text-white' : '' }}">
        Restreints
    </a>
    <a href="{{ url()->current() }}?status=banned" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 filter-btn {{ request('status') == 'banned' ? 'active btn-primary text-white' : '' }}">
        Bannis
    </a>
</div>
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Rechercher un nom ou un email...">
            <div id="searchSpinner" class="spinner-border spinner-border-sm text-primary position-absolute end-0 me-3 mt-2 d-none" role="status"></div>
        </div>
    </div>
</div>
<div class="container-fluid py-4 bg-light min-vh-100">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
        <div class="text-center text-md-start">
           <h1 class="h3 fw-bold text-primary mb-0 d-flex align-items-center flex-wrap gap-2">
    <i class="bi bi-people-fill"></i>
    <span>{{ $title ?? 'Utilisateurs' }}</span>
    
    <span id="searchBadge" class="badge bg-info-subtle text-info border border-info-subtle rounded-pill fs-6 d-none">
        <i class="bi bi-filter me-1"></i> Filtre actif
        <button type="button" id="clearSearch" class="btn-close ms-1" style="font-size: 0.5rem;" aria-label="Close"></button>
    </span>
</h1>
          <p class="text-muted small mb-0">Total : <span id="userCount">{{ $users->total() }}</span> membres</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
    </div>

    <div class="d-none d-md-block card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="ps-4">Utilisateur</th>
                        <th>Email</th>
                        <th>Statut</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="d-block fw-bold">{{ $user->name }}</span>
                                    <small class="text-muted">Inscrit le {{ $user->created_at->format('d/m/Y') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>@include('admin.users.partials.status-badge', ['user' => $user])</td>
                        <td class="text-end pe-4">
                            @include('admin.users.partials.actions', ['user' => $user])
                        </td>
                    </tr>
                    
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-md-none row g-3">
        @forelse($users as $user)
        <div class="col-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-3">
                <div class="avatar-md bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold mx-auto mb-2" style="width: 50px; height: 50px;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h6 class="fw-bold text-truncate mb-1">{{ $user->name }}</h6>
                <div class="mb-2">
                    @include('admin.users.partials.status-badge', ['user' => $user])
                </div>
                <div class="d-flex justify-content-center gap-2 mb-3">
                     @include('admin.users.partials.actions', ['user' => $user])
                </div>
                <div class="d-grid mt-auto">
                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-primary rounded-pill">Profil</a>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Aucun utilisateur</p>
            </div>
            
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $users->links() }}
    </div>
</div>

@include('admin.users.partials.modals')

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Initialisation des modales
    const modalIds = ['restrictModal', 'unrestrictModal', 'banModal'];
    const modales = {};
    
    modalIds.forEach(id => {
        const el = document.getElementById(id);
        if(el) modales[id.replace('Modal', '')] = new bootstrap.Modal(el);
    });

    // 2. Gestionnaire des boutons d'action (Modales)
    function setupTrigger(className, modalKey, formId, nameId, actionPath) {
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.' + className);
            if (btn) {
                const id = btn.dataset.userId;
                const name = btn.dataset.userName;
                document.getElementById(nameId).textContent = name;
                document.getElementById(formId).action = `/admin/users/${id}/${actionPath}`;
                modales[modalKey].show();
            }
        });
    }

    setupTrigger('restrict-trigger', 'restrict', 'restrictForm', 'restrictUserName', 'restrict');
    setupTrigger('unrestrict-trigger', 'unrestrict', 'unrestrictForm', 'unrestrictUserName', 'unrestrict');
    setupTrigger('ban-trigger', 'ban', 'banForm', 'banUserName', 'ban');

    // 3. Suggestions de motifs de ban
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('reason-suggestion')) {
            document.getElementById('banned_reason_input').value = e.target.innerText;
        }
    });

    // 4. Système de Recherche AJAX
    let searchTimer;
    const searchInput = document.getElementById('searchInput');
    const spinner = document.getElementById('searchSpinner');
    const badge = document.getElementById('searchBadge');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value;
            
            // Gestion du badge de filtre
            if (query.length > 0) {
                badge.classList.remove('d-none');
            } else {
                badge.classList.add('d-none');
            }

            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                if(spinner) spinner.classList.remove('d-none');

                fetch(`${window.location.pathname}?search=${query}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Mise à jour Table PC et Cards Mobile
                    const newTable = doc.querySelector('tbody');
                    const newCards = doc.querySelector('.d-md-none.row');
                    const newCount = doc.getElementById('userCount');

                    if(newTable) document.querySelector('tbody').innerHTML = newTable.innerHTML;
                    if(newCards) document.querySelector('.d-md-none.row').innerHTML = newCards.innerHTML;
                    if(newCount) document.getElementById('userCount').textContent = newCount.textContent;
                    
                    if(spinner) spinner.classList.add('d-none');
                })
                .catch(error => console.error('Erreur recherche:', error));
            }, 400);
        });
    }

    // 5. Bouton effacer la recherche
    const clearBtn = document.getElementById('clearSearch');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
        });
    }

    // 6. Auto-fermeture des alertes
    setTimeout(function() {
        let alertEl = document.querySelector('.alert');
        if (alertEl) {
            let bsAlert = new bootstrap.Alert(alertEl);
            bsAlert.close();
        }
    }, 5000);
});
</script>
@endpush
@push('style')
    <style>
    .badge {
        font-weight: 600;
        letter-spacing: 0.3px;
        font-size: 0.75rem;
    }
    .bg-danger-subtle { background-color: #f8d7da !important; color: #842029 !important; }
    .bg-success-subtle { background-color: #d1e7dd !important; color: #0f5132 !important; }
    .bg-warning-subtle { background-color: #fff3cd !important; color: #664d03 !important; }
    .bg-primary-subtle { background-color: #cfe2ff !important; color: #084298 !important; }
</style>
@endpush