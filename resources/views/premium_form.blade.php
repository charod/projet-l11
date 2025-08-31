<form action="{{ route('premium.checkout') }}" method="POST" class="d-flex flex-column gap-2">
    @csrf

    <label for="type">Type :</label>
    <select name="type" id="type" class="form-control" onchange="toggleArticleSelect(this.value)">
        <option value="article">Mettre en avant une annonce</option>
        <option value="user">Activer Premium pour mes annonces</option>
    </select>

    <label for="option">Option :</label>
    <select name="option" id="option" class="form-control">
        <option value="featured">Featured</option>
        <option value="urgent">Urgent</option>
        <option value="both">Les deux</option>
    </select>

    <label for="days">Nombre de jours :</label>
    <input type="number" name="days" id="days" min="1" max="30" value="1" class="form-control" required>

    <div id="article-select">
        <label for="article_id">Sélectionner l'article :</label>
        <select name="article_id" id="article_id" class="form-control">
            <option value="">-- Choisir un article --</option>
            @foreach($articles as $article)
                <option value="{{ $article->id }}">{{ $article->title }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary mt-2">Payer / Activer</button>
</form>

<script>
function toggleArticleSelect(type) {
    document.getElementById('article-select').style.display = (type === 'article') ? 'block' : 'none';
}

window.addEventListener('DOMContentLoaded', () => {
    toggleArticleSelect(document.getElementById('type').value);
});
</script>
