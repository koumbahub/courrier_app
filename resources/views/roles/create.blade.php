@extends('layouts.app')
@section('title', 'Ajouter un rôle')
@section('contenu')
<h1>Ajouter un rôle</h1>
<form action="{{ route('roles.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nom" class="form-label">Nom du rôle</label>
        <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" required>
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection 