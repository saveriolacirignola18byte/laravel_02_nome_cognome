<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Pirati dei Caraibi - Home</title>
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
        <h1>Blog dei Pirati dei Caraibi</h1>
        <p>Ecco le ultime avventure dal mare dei Caraibi:</p>

        <section>
            @foreach ($articles as $article)
                <article>
                    <h2>{{ $article['title'] }}</h2>
                    <p><strong>Capitano:</strong> {{ $article['captain'] }}</p>
                    <!-- Link alla rotta parametrica passando l'ID dell'articolo -->
                    <a href="{{ route('dettaglio.articolo', ['id' => $article['id']]) }}">Leggi l'articolo</a>
                </article>
                <hr>
            @endforeach
        </section>
    </main>

</body>
</html>