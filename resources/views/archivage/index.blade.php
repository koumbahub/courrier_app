@extends('layouts.app')
@section('title', 'Courriers archivés')
@section('contenu')
<h1>Courriers archivés</h1>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Référence</th>
            <th>Objet</th>
            <th>Type</th>
            <th>Date archivage</th>
            <th>Pièce jointe</th>
        </tr>
    </thead>
    <tbody>
        @foreach($courriers as $courrier)
        <tr>
            <td>{{ $courrier->reference }}</td>
            <td>{{ $courrier->objet }}</td>
            <td>{{ ucfirst($courrier->type) }}</td>
            <td>{{ $courrier->date_archivage }}</td>
            <td>
                @if($courrier->fichier_pdf)
                    <a href="{{ asset('storage/'.$courrier->fichier_pdf) }}" target="_blank">Voir le PDF</a>
                @else
                    Aucune
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection 