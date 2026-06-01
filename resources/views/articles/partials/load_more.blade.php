@foreach($articles as $article)
    @php
        $firstPhoto = $article->photos->first();
        $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/' . $firstPhoto->path)) : asset('images/default.jpg');
        $userName = $article->user->name ?? 'Vendeur';
        $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444'];
        $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
    @endphp

    <div class="col-6 col-md-4 col-lg-3 article-item">
        <div class="d-flex align-items-center mb-2 px-1">
            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" 
                 style="width: 24px; height: 24px; font-size: 10px; background-color: {{ $userColor }};">
                {{ strtoupper(substr($userName, 0, 1)) }}
            </div>
            <span class="fw-700 text-dark small text-truncate">{{ $userName }}</span>
            <i class="bi bi-star-fill text-warning ms-1" style="font-size: 10px;"></i>
            <b class="ms-1 text-dark" style="font-size: 11px;">{{ number_format($article->user->moyenneAvis(), 1) }}</b>
        </div>

        <div class="position-relative rounded-4 overflow-hidden mb-2 shadow-sm bg-light" style="height: 200px;">
            <a href="{{ route('articles.show', $article->id) }}">
                <img src="{{ $imageSrc }}" class="w-100 h-100 object-fit-cover transition-img" alt="{{ $article->name }}">
            </a>
            @if($article->is_urgent)
                <span class="position-absolute top-0 start-0 m-2 badge bg-danger rounded-pill shadow-sm" style="font-size: 0.6rem;">Urgent</span>
            @endif
             {{-- Bouton favoris --}}
        <div class="position-absolute top-0 end-0 p-2" onclick="event.stopPropagation()">
            @auth
            <form action="{{ route('articles.favorite', $article) }}" method="POST" class="favorite-form-article">
            @csrf
            @if(auth()->user()->favoriteArticles->contains($article))
                @method('DELETE')
                <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:32px; height:32px;">
                    <i class="bi bi-heart-fill text-danger"></i>
                </button>
            @else
                <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:32px; height:32px;">
                    <i class="bi bi-heart text-muted"></i>
                </button>
            @endif
        </form>
            @endauth
        </div>
        </div>

        <div class="px-1">
            <h6 class="fw-600 text-dark mb-1 text-truncate">{{ $article->name }}</h6>
            <div class="fw-800 text-indigo-main fs-5 mb-1">{{ number_format($article->price, 0, ',', ' ') }} €</div>
                 {{-- Livraison / Main Propre Dynamique --}}
        <div class="text-muted mb-1" style="font-size: 12px;">
            @if($article->type_remise === 'main_propre')
                <i class="bi bi-hand-index-thumb me-1"></i> Main propre
            @else
                <i class="bi bi-truck me-1"></i> Livraison possible
            @endif
        </div>
            <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 11px;">
                <span class="text-truncate"><i class="bi bi-geo-alt"></i> {{ $article->city->name ?? 'France' }}</span>
                <span>{{ $article->created_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
@endforeach
<script>
    document.addEventListener('submit', function(e) {
    // On vérifie si le formulaire soumis a bien notre classe
    const form = e.target.closest('.favorite-form-article');
    
    if (form) {
        e.preventDefault(); // STOP le rechargement de page JSON
        
        const button = form.querySelector('button');
        if (button.disabled) return;
        button.disabled = true;

        const actionUrl = form.action;
        const methodInput = form.querySelector('input[name="_method"]');
        const isDelete = methodInput && methodInput.value === 'DELETE';

        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': isDelete ? 'DELETE' : 'POST'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // SYNCHRONISATION : On cherche tous les formulaires avec la même action URL
                const allRelatedForms = document.querySelectorAll(`.favorite-form-article[action="${actionUrl}"]`);
                
                allRelatedForms.forEach(relatedForm => {
                    const icon = relatedForm.querySelector('i');
                    const mInput = relatedForm.querySelector('input[name="_method"]');

                    if (data.action === 'added') {
                        // État : Favori (Rouge)
                        icon.classList.remove('bi-heart', 'text-muted');
                        icon.classList.add('bi-heart-fill', 'text-danger');
                        if (!mInput) {
                            const input = document.createElement('input');
                            input.type = 'hidden'; 
                            input.name = '_method'; 
                            input.value = 'DELETE';
                            relatedForm.appendChild(input);
                        }
                    } else {
                        // État : Normal (Gris)
                        icon.classList.remove('bi-heart-fill', 'text-danger');
                        icon.classList.add('bi-heart', 'text-muted');
                        if (mInput) mInput.remove();
                    }
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            // Optionnel : si tu as SweetAlert
            // Swal.fire('Erreur', 'Impossible de mettre à jour le favori', 'error');
        })
        .finally(() => {
            // Réactiver tous les boutons liés
            document.querySelectorAll(`.favorite-form-article[action="${actionUrl}"] button`)
                .forEach(b => b.disabled = false);
        });
    }
});
</script>