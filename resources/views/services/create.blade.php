@extends('layouts.app')
@section('title', 'Nouveau service')
@section('contenu')
<h1>Nouveau service</h1>
<form action="{{ route('services.store') }}" method="POST">
    @csrf
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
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
    <a href="{{ route('services.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection 