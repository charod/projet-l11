@auth
    <div class="card mt-4">
        <div class="card-header">
            Recevez une alerte pour cette recherche !
        </div>
        <div class="card-body d-flex align-items-center justify-content-between">
            <p class="mb-0">
                Vous ne trouvez pas ce que vous cherchez ? Nous vous informerons lorsqu'un article correspondant à
                "<strong>{{ request('query') }}</strong>" sera disponible.
            </p>
            <form action="{{ route('search.subscribe') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="search_query" value="{{ request('query') }}">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-bell me-1"></i> M'alerter
                </button>
            </form>
        </div>
    </div>
@else
    <div class="alert alert-info mt-4" role="alert">
        <i class="fas fa-info-circle me-1"></i> <a href="{{ route('login') }}">Connectez-vous</a> pour recevoir des alertes de recherche !
    </div>
@endauth