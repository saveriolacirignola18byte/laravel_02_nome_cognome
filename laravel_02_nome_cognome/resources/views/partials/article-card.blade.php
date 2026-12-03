<div class="col-md-6 col-lg-4">
    <article class="card h-100">
        <div class="card-body">
            <h2 class="card-title h5">{{ $article['title'] }}</h2>
            <p class="text-muted">{{ $article['genre'] }} - {{ $article['year'] }}</p>
            <a class="btn btn-dark" href="{{ route('article', ['id' => $id]) }}">Leggi l'articolo</a>
        </div>
    </article>
</div>