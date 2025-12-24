@extends('layout.app')

@section('content')
    <h2>Fan ID</h2>

    <p>Remplissez ce formulaire pour créer votre Fan ID.</p>

    <form>
        <div>
            <label>Nom complet</label><br>
            <input type="text" name="full_name">
        </div>

        <div>
            <label>Email</label><br>
            <input type="email" name="email">
        </div>

        <div>
            <label>Pays</label><br>
            <input type="text" name="country">
        </div>

        <button type="button">Envoyer (maquette)</button>
    </form>
@endsection


