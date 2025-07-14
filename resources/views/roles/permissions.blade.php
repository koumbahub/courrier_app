@extends('layouts.app')
@section('title', 'Attribution des permissions')
@section('contenu')
<h1>Attribuer des permissions au rôle : {{ $role->nom }}</h1>
<form action="{{ route('roles.updatePermissions', $role) }}" method="POST">
    @csrf
    @method('PUT')
    @foreach($permissions as $permission)
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
            <label class="form-check-label">{{ $permission->nom }}</label>
        </div>
    @endforeach
    <button type="submit" class="btn btn-success mt-3">Enregistrer</button>
    <a href="{{ route('roles.index') }}" class="btn btn-secondary mt-3">Annuler</a>
</form>
@endsection 