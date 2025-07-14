<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PositionPermissionController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Réactiver l'authentification
        $this->middleware('auth');
    }
    /**
     * Afficher la page de gestion des permissions par position
     */
    public function index()
    {
        try {
            Log::info('PositionPermissionController@index - Début');
            
            // Charger les positions avec leurs permissions
            $positions = Position::with('permissions')->get();
            Log::info('Positions récupérées', ['count' => $positions->count()]);
            
            $permissions = Permission::all();
            Log::info('Permissions récupérées', ['count' => $permissions->count()]);
            
            Log::info('PositionPermissionController@index - Fin');
            
            return view('positions.permissions', compact('positions', 'permissions'));
        } catch (\Exception $e) {
            Log::error('Erreur dans PositionPermissionController@index', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors du chargement des permissions : ' . $e->getMessage());
        }
    }

    /**
     * Afficher les permissions d'une position spécifique
     */
    public function show($positionId)
    {
        $position = Position::with('permissions')->findOrFail($positionId);
        $permissions = Permission::all();
        
        return view('positions.permissions-edit', compact('position', 'permissions'));
    }

    /**
     * Mettre à jour les permissions d'une position
     */
    public function update(Request $request, $positionId)
    {
        $position = Position::findOrFail($positionId);
        
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            DB::beginTransaction();
            
            // Synchroniser les permissions
            $position->permissions()->sync($request->permissions ?? []);
            
            DB::commit();

            return redirect()->route('positions.permissions.index')
                ->with('success', 'Permissions mises à jour avec succès pour la position : ' . $position->nom);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour des permissions : ' . $e->getMessage());
        }
    }

    /**
     * Mettre à jour toutes les permissions en masse
     */
    public function updateAll(Request $request)
    {
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'array',
            'permissions.*.*' => 'exists:permissions,id'
        ]);

        try {
            DB::beginTransaction();
            
            foreach ($request->permissions as $positionId => $permissionIds) {
                $position = Position::find($positionId);
                if ($position) {
                    $position->permissions()->sync($permissionIds ?? []);
                }
            }
            
            DB::commit();

            return redirect()->route('positions.permissions.index')
                ->with('success', 'Toutes les permissions ont été mises à jour avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour des permissions : ' . $e->getMessage());
        }
    }

    /**
     * Obtenir les permissions d'une position en JSON
     */
    public function getPermissions($positionId)
    {
        $position = Position::with('permissions')->findOrFail($positionId);
        
        return response()->json([
            'position' => $position,
            'permissions' => $position->permissions->pluck('id')->toArray()
        ]);
    }
}
