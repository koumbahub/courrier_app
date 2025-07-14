@extends('layouts.app')
@section('title', 'Modifier le rôle')
@section('contenu')
<h1>Modifier le rôle</h1>
<form action="{{ route('roles.update', $role) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nom" class="form-label">Nom du rôle</label>
        <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $role->nom) }}" required>
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection 