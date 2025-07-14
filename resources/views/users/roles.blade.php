@extends('layouts.app')
@section('title', 'Attribution des rôles')
@section('contenu')
<h1>Attribuer des rôles à {{ $user->nom }} {{ $user->prenom }}</h1>
<form action="{{ route('users.updateRoles', $user) }}" method="POST">
    @csrf
    @method('PUT')
    @foreach($roles as $role)
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}"
                {{ in_array($role->id, $userRoles) ? 'checked' : '' }}>
            <label class="form-check-label">{{ $role->nom }}</label>
        </div>
    @endforeach
    <button type="submit" class="btn btn-success mt-3">Enregistrer</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary mt-3">Annuler</a>
</form>
@endsection 