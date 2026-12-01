@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des Equipe</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>NumEquipe</th>
            <th>code</th>
            <th>libelle</th>
            <th>secteur</th>

        </tr>
        </thead>
        @foreach($equipes as $eq)
            <tr>
                <td>{{$eq->numEqu}}</td>
                <td>{{$eq->code}}</td>
                <td>{{$eq->libelle}}</td>
                <td>{{$eq->secteur}}</td>
            </tr>
        @endforeach
    </table>
@endsection
