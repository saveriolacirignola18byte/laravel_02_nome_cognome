<?php

use Illuminate\Support\Facades\Route;

$articles = [
    1 => [
        'title' => 'Final Fantasy VII',
        'year' => 1997,
        'genre' => 'JRPG',
        'text' => 'Uscito nel 1997 per PlayStation, è uno dei capitoli più amati della serie. Il protagonista è Cloud Strife, un ex soldato che si unisce a un gruppo di ribelli contro la compagnia Shinra.',
    ],
    2 => [
        'title' => 'Chrono Trigger',
        'year' => 1995,
        'genre' => 'JRPG',
        'text' => 'Uscito nel 1995 per Super Nintendo, racconta un viaggio nel tempo: un gruppo di eroi attraversa epoche diverse per fermare una catastrofe.',
    ],
    3 => [
        'title' => 'Kingdom Hearts',
        'year' => 2002,
        'genre' => 'Action RPG',
        'text' => 'Nasce dall’incontro tra personaggi Square Enix e personaggi Disney. Il protagonista Sora viaggia tra mondi diversi insieme a Paperino e Pippo.',
    ],
    4 => [
        'title' => 'Dragon Quest XI',
        'year' => 2017,
        'genre' => 'JRPG',
        'text' => 'Fa parte di una serie molto famosa in Giappone, con i personaggi disegnati da Akira Toriyama. Il protagonista è un eroe con un destino speciale, in viaggio per salvare il mondo.',
    ],
    5 => [
        'title' => 'NieR:Automata',
        'year' => 2017,
        'genre' => 'Action RPG',
        'text' => 'Sviluppato da PlatinumGames e pubblicato da Square Enix, è diretto da Yoko Taro. Si controllano androidi che combattono per riconquistare la Terra.',
    ],
];

Route::get('/', function () use ($articles) {
    return view('homepage', ['articles' => $articles]);
})->name('homepage');

Route::view('/chi-siamo', 'about')->name('about');

Route::view('/servizi', 'services')->name('services');

Route::get('/articoli/{id}', function (string $id) use ($articles) {
    if (!array_key_exists($id, $articles)) {
        abort(404);
    }

    return view('article', ['article' => $articles[$id]]);
})->name('article');