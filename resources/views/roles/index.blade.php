@extends('layouts.app')
@section('title', 'Liste des rôles')
@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Rôles</h1>
    <a href="{{ route('roles.create') }}" class="btn btn-primary">Ajouter un rôle</a>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $role)
        <tr>
            <td>{{ $role->nom }}</td>
            <td>
                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('roles.destroy', $role) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Voulez-vous vraiment supprimer ce rôle ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                </form>
                <a href="{{ route('roles.editPermissions', $role) }}" class="btn btn-sm btn-secondary">Gérer les permissions</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection 