<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article['title'] }}</title>
</head>
<body>

    <header>
        <nav>
            <ul>
                <li><a href="{{ route('homepage') }}">Home</a></li>
                <li><a href="{{ route('chi-siamo') }}">Chi siamo</a></li>
                <li><a href="{{ route('servizi') }}">Servizi</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <article>
            <h1>{{ $article['title'] }}</h1>
            <p><strong>Capitano:</strong> {{ $article['captain'] }}</p>
            <p><strong>Nave:</strong> {{ $article['ship'] }}</p>
            <p>{{ $article['description'] }}</p>
        </article>

        <br>
        <a href="{{ route('homepage') }}">← Torna all'elenco articoli</a>
    </main>

</body>
</html>