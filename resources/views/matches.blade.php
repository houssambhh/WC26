@extends('layout.app')

@section('content')
    <h2>Liste des matchs</h2>

    <ul>
        @foreach($matches as $match)
            <li>
                <strong>{{ $match['teams'] }}</strong> - {{ $match['date'] }} - {{ $match['stadium'] }}
                <a href="{{ route('matches.show') }}">Voir</a>
            </li>
        @endforeach
    </ul>
@endsection
