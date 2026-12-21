<?php

use Illuminate\Support\Facades\Route;

$articles = [
    1 => [
        'id' => 1,
        'title' => 'La Maledizione della Prima Luna',
        'captain' => 'Jack Sparrow',
        'ship' => 'Perla Nera',
        'description' => 'Il capitano Jack Sparrow tenta di riprendersi la Perla Nera rubata dal malvagio capitan Barbossa.',
    ],
    2 => [
        'id' => 2,
        'title' => 'La Maledizione del Forziere Fantasma',
        'captain' => 'Davy Jones',
        'ship' => 'Olandese Volante',
        'description' => 'Jack Sparrow deve saldare il suo debito di sangue con il terribile Davy Jones, signore dei mari.',
    ],
    3 => [
        'id' => 3,
        'title' => 'Ai Confini del Mondo',
        'captain' => 'Hector Barbossa',
        'ship' => 'Perla Nera',
        'description' => 'I Pirati Nobili si uniscono per salvare Jack dallo scrigno di Davy Jones e affrontare la flotta inglese.',
    ],
];

Route::get('/', function () use ($articles) {
    return view('welcome', ['articles' => $articles]);
})->name('homepage');

Route::view('/chi-siamo', 'about')->name('chi-siamo');

Route::view('/servizi', 'services')->name('servizi');

Route::get('/articoli/{id}', function (string $id) use ($articles) {
    if (! array_key_exists($id, $articles)) {
        abort(404);
    }

    return view('details', ['article' => $articles[$id]]);
})->whereNumber('id')->name('dettaglio.articolo');
