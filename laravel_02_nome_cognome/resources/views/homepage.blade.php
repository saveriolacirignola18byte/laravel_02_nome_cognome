@extends('layouts.app')

@section('titolo', 'Homepage')

@section('contenuto')
    <h1>I videogiochi di Square Enix</h1>
    <p>Square Enix nasce nel 2003 dalla fusione tra Square ed Enix. Qui trovi alcuni dei suoi giochi più importanti.</p>

    <div class="row g-3">
        @foreach ($articles as $id => $article)
            @include('partials.article-card', ['id' => $id, 'article' => $article])
        @endforeach
    </div>
@endsection