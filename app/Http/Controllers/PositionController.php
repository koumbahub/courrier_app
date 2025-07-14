<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Position;
use Illuminate\Support\Facades\Validator;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = Position::all();
        return view('positions.index', compact('positions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('positions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'date_debut_creat' => 'required|date',
            'date_fin_creat' => 'nullable|date|after:date_debut_creat',
        ], [
            'nom.required' => 'Le nom de la position est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'date_debut_creat.required' => 'La date de début de création est requise.',
            'date_debut_creat.date' => 'La date de début doit être une date valide.',
            'date_fin_creat.date' => 'La date de fin doit être une date valide.',
            'date_fin_creat.after' => 'La date de fin doit être postérieure à la date de début.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $position = Position::create($request->all());
            return redirect()->route('positions.index')
                ->with('success', 'Position créée avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la position : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $position = Position::with(['agentPositions.user'])->findOrFail($id);
            return view('positions.show', compact('position'));
        } catch (\Exception $e) {
            return redirect()->route('positions.index')
                ->with('error', 'Position non trouvée.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $position = Position::findOrFail($id);
            return view('positions.edit', compact('position'));
        } catch (\Exception $e) {
            return redirect()->route('positions.index')
                ->with('error', 'Position non trouvée.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'date_debut_creat' => 'required|date',
            'date_fin_creat' => 'nullable|date|after:date_debut_creat',
        ], [
            'nom.required' => 'Le nom de la position est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'date_debut_creat.required' => 'La date de début de création est requise.',
            'date_debut_creat.date' => 'La date de début doit être une date valide.',
            'date_fin_creat.date' => 'La date de fin doit être une date valide.',
            'date_fin_creat.after' => 'La date de fin doit être postérieure à la date de début.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $position = Position::findOrFail($id);
            $position->update($request->all());
            return redirect()->route('positions.index')
                ->with('success', 'Position mise à jour avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de la position : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $position = Position::findOrFail($id);
            
            // Vérifier si la position est utilisée par des agents
            if ($position->agentPositions()->count() > 0) {
                return redirect()->route('positions.index')
                    ->with('error', 'Impossible de supprimer cette position car elle est assignée à des agents.');
            }
            
            $position->delete();
            return redirect()->route('positions.index')
                ->with('success', 'Position supprimée avec succès !');
        } catch (\Exception $e) {
            return redirect()->route('positions.index')
                ->with('error', 'Erreur lors de la suppression de la position : ' . $e->getMessage());
        }
    }



    /**
     * Get available positions (not assigned to agents)
     */
    public function getAvailable()
    {
        try {
            $positions = Position::whereDoesntHave('agentPositions')->get();
            return response()->json($positions);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la récupération des positions disponibles'], 500);
        }
    }
}
