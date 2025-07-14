@extends('layouts.app')
@section('title', 'Nouvelle position')
@section('contenu')
<h1>Nouvelle position</h1>
<form action="{{ route('positions.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required>
    </div>
    <div class="mb-3">
        <label for="date_debut_creat" class="form-label">Date début</label>
        <input type="date" class="form-control" id="date_debut_creat" name="date_debut_creat" required>
    </div>
    <div class="mb-3">
        <label for="date_fin_creat" class="form-label">Date fin</label>
        <input type="date" class="form-control" id="date_fin_creat" name="date_fin_creat">
    </div>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="{{ route('positions.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
 