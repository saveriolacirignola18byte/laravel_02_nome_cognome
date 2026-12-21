<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Siamo</title>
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
        <h1>Chi siamo</h1>
        <p>Siamo una ciurma di sviluppatori appassionati della saga dei Pirati dei Caraibi e di Laravel!</p>
    </main>

</body>
</html>