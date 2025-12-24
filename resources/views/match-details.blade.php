@extends('layout.app')

@section('content')
    <h2>Détails du match</h2>

    <p><strong>Match :</strong> {{ $match['teams'] }}</p>
    <p><strong>Date :</strong> {{ $match['date'] }}</p>
    <p><strong>Stade :</strong> {{ $match['stadium'] }}</p>
    <p><strong>Prix :</strong> {{ $match['price'] }} MAD</p>
    <p>{{ $match['description'] }}</p>

    <a href="{{ route('matches.index') }}">← Retour à la liste des matchs</a>
@endsection


