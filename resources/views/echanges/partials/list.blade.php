@foreach($articles as $article)
    <div class="bg-white rounded shadow p-4">
        @if($article->photos->first())
            <img src="{{ $article->photos->first()->url }}" alt="{{ $article->name }}"
                 class="w-full h-48 object-cover rounded mb-4">
        @endif
        <h2 class="text-xl font-semibold text-indigo-600">{{ $article->name }}</h2>
        <p class="text-gray-700 mt-2">{{ Str::limit($article->description, 100) }}</p>
        <p class="text-gray-900 font-bold mt-4">{{ $article->price }} €</p>
        <a href="{{ route('articles.show', $article->id) }}"
           class="inline-block mt-4 px-4 py-2 bg-indigo-500 text-white rounded hover:bg-indigo-600">Voir détail</a>
    </div>
@endforeach
