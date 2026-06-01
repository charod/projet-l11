@foreach($annonces as $item)
    @php
        $modelName = class_basename($item);
        $config = [
            'Article' => ['route' => route('articles.show', $item->id), 'price' => number_format($item->price, 0, ',', ' ').' €', 'label' => 'Vente'],
            'Echange' => ['route' => route('echanges.show', $item->id), 'price' => 'Troc', 'label' => 'Échange'],
            'Donation' => ['route' => route('donations.show', $item->id), 'price' => 'Gratuit', 'label' => 'Don'],
        ][$modelName];
        
        $firstPhoto = $item->photos->first();
        $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/' . $firstPhoto->path)) : asset('images/default.jpg');
       
           
         @endphp

    <div class="col-6 col-md-4 col-lg-3 annonce-item">
        {{-- Seller Info --}}
        <div class="d-flex align-items-center mb-2 px-1">
            <div class="bg-indigo-main rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                <span class="text-white fw-bold" style="font-size: 10px;">{{ strtoupper(substr($item->user->name, 0, 1)) }}</span>
            </div>
            <span class="fw-700 text-dark small text-truncate">{{ $item->user->name }}</span>
        </div>

        {{-- Image --}}
        <div class="position-relative rounded-4 overflow-hidden mb-2" style="height: 200px;">
            <a href="{{ $config['route'] }}">
                <img src="{{ $imageSrc }}" class="w-100 h-100 object-fit-cover transition-img" alt="{{ $item->name }}">
            </a>
            <span class="position-absolute top-0 start-0 m-2 badge bg-dark opacity-75 rounded-pill" style="font-size: 0.6rem;">
                {{ $config['label'] }}
            </span>
        </div>

        {{-- Infos --}}
        <div class="px-1">
            <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 1rem;">{{ $item->name }}</h6>
            <div class="fw-800 fs-5 mb-1 text-indigo-main">{{ $config['price'] }}</div>
            <div class="text-muted small text-truncate">
                <i class="bi bi-geo-alt"></i> {{ $item->city->name }}
            </div>
        </div>
    </div>
@endforeach