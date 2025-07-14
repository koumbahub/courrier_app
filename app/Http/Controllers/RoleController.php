<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;

class RoleController extends Controller
{
    public function editPermissions($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        return view('roles.permissions', compact('role', 'permissions', 'rolePermissions'));
    }

    public function updatePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->permissions()->sync($request->input('permissions', []));
        return redirect()->route('roles.index')->with('success', 'Permissions mises à jour !');
    }

    public function index()
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:roles,nom',
        ], [
            'nom.required' => 'Le nom du rôle est requis.',
            'nom.unique' => 'Ce rôle existe déjà.'
        ]);

        \App\Models\Role::create([
            'nom' => $request->nom
        ]);

        return redirect()->route('roles.index')->with('success', 'Rôle ajouté avec succès !');
    }

    public function edit($id)
    {
        $role = \App\Models\Role::findOrFail($id);
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = \App\Models\Role::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255|unique:roles,nom,' . $role->id,
        ], [
            'nom.required' => 'Le nom du rôle est requis.',
            'nom.unique' => 'Ce rôle existe déjà.'
        ]);
        $role->update(['nom' => $request->nom]);
        return redirect()->route('roles.index')->with('success', 'Rôle modifié avec succès !');
    }

    public function destroy($id)
    {
        $role = \App\Models\Role::findOrFail($id);
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Rôle supprimé avec succès !');
    }
} 