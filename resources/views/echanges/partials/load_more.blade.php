@foreach($echanges as $echange)
    @php
        $firstPhoto = $echange->photos->first();
        $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/' . $firstPhoto->path)) : asset('images/default.jpg');
        $userName = $echange->user->name ?? 'Utilisateur';
        $userAvatar = ($echange->user && $echange->user->avatar) ? asset('storage/avatars/' . $echange->user->avatar) : null;
        $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
        $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
    @endphp

    <div class="col echange-item">
        <div class="product-item-container clickable-card" onclick="window.location.href='{{ route('echanges.show', $echange->id) }}'">
            
            {{-- 1. Infos Vendeur --}}
            <div class="d-flex align-items-center mb-2 px-1">
                <div class="rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm overflow-hidden" 
                     style="width: 22px; height: 22px; background-color: {{ $userAvatar ? '#f8f9fa' : $userColor }}; border: 1px solid rgba(0,0,0,0.05);">
                    @if($userAvatar)
                        <img src="{{ $userAvatar }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span class="text-white fw-bold" style="font-size: 9px;">{{ strtoupper(substr($userName, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="d-flex align-items-center gap-1">
                    <span class="fw-700 text-dark small text-truncate" style="max-width: 80px;">{{ $userName }}</span>
                    <span class="text-warning small d-flex align-items-center" style="font-size: 10px;">
                        <i class="bi bi-star-fill"></i>
                        <b class="ms-1 text-dark">{{ number_format($echange->user->moyenneAvis(), 1) }}</b>
                    </span>
                </div>
            </div>

            {{-- 2. Image --}}
            <div class="position-relative rounded-4 overflow-hidden mb-2 shadow-sm-hover" style="height: 190px; background: #f8f9fa;">
                <img src="{{ $imageSrc }}" class="w-100 h-100 object-fit-cover transition-img" alt="{{ $echange->name }}">
                <span class="position-absolute top-0 start-0 m-2 badge bg-warning text-dark rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.7rem; z-index: 2;">
                    <i class="bi bi-arrow-left-right me-1"></i>Échange
                </span>
                  <div class="position-absolute top-0 end-0 p-2" style="z-index: 3;" onclick="event.stopPropagation()">
                        <form action="{{ route('echanges.favorite', $echange) }}" method="POST" class="favorite-form-echange">
                            @csrf
                            @php $isFavorite = auth()->user()->favoriteEchanges->contains($echange); @endphp
                            <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:32px; height:32px;">
                                <i class="bi {{ $isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart text-muted' }}"></i>
                            </button>
                        </form>
                    </div>
            </div>

            {{-- 3. Infos Texte --}}
            <div class="px-1">
                <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 0.95rem;">{{ $echange->name }}</h6>
                <div class="text-muted mb-1" style="font-size: 12px;">
                    <i class="bi bi-hand-index-thumb me-1"></i> Main propre
                </div>
                <div class="text-muted d-flex justify-content-between align-items-center" style="font-size: 11px;">
                    <span class="text-truncate">{{ $echange->city->name ?? 'France' }}</span>
                    <span>{{ $echange->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
@endforeach
<script>
    document.querySelectorAll('.favorite-form-echange').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const button = form.querySelector('button');
        if (button.disabled) return;
        button.disabled = true;

        const actionUrl = form.action;
        
        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'POST'
            }
        })
        .then(r => r.json())
        .then(data => {
            // Synchronisation de tous les boutons d'échange ayant la même URL
            const allRelatedForms = document.querySelectorAll(`.favorite-form-echange[action="${actionUrl}"]`);
            
            allRelatedForms.forEach(relatedForm => {
                const icon = relatedForm.querySelector('i');
                const btn = relatedForm.querySelector('button');

                if (data.is_favorite) {
                    icon.classList.remove('bi-heart', 'text-muted');
                    icon.classList.add('bi-heart-fill', 'text-danger');
                } else {
                    icon.classList.remove('bi-heart-fill', 'text-danger');
                    icon.classList.add('bi-heart', 'text-muted');
                }
                
                // Animation de confirmation
                btn.style.transform = 'scale(1.2)';
                setTimeout(() => btn.style.transform = 'scale(1)', 200);
            });
        })
        .catch(error => console.error('Erreur:', error))
        .finally(() => {
            document.querySelectorAll(`.favorite-form-echange[action="${actionUrl}"] button`)
                .forEach(b => b.disabled = false);
        });
    });
});
</script>