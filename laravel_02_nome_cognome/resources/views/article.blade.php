@extends('layouts.app')

@section('titolo', $article['title'])

@section('contenuto')
    <h1>{{ $article['title'] }}</h1>
    <p class="text-muted">{{ $article['genre'] }} - {{ $article['year'] }}</p>
    <p>{{ $article['text'] }}</p>
    <a class="btn btn-outline-dark" href="{{ route('homepage') }}">Torna alla Homepage</a>
@endsection