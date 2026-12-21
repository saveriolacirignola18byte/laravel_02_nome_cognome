<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I Nostri Servizi</title>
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
        <h1>I Nostri Servizi Pirate-Tech</h1>
        <ul>
            <li>Mappatura delle rotte navali nei Caraibi</li>
            <li>Ricerca di forzieri e tesori nascosti</li>
            <li>Sviluppo di applicazioni web con Laravel</li>
        </ul>
    </main>

</body>
</html>