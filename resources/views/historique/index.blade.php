@extends('layouts.app')
@section('title', 'Historique des courriers')
@section('contenu')
<h1>Historique des courriers</h1>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Courrier</th>
            <th>Action</th>
            <th>Utilisateur</th>
            <th>Statut</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($historiques as $historique)
        <tr>
            <td>{{ $historique->courrier->reference ?? '' }}</td>
            <td>{{ $historique->action }}</td>
            <td>{{ $historique->user->nom ?? '' }} {{ $historique->user->prenom ?? '' }}</td>
            <td>{{ $historique->statut }}</td>
            <td>{{ $historique->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection 