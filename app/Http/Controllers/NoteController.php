<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notes = \App\Models\Note::all();
        return view('notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'courrier_id' => 'required|exists:courriers,id',
            'contenu' => 'required|string|max:1000',
        ]);

        try {
            $note = \App\Models\Note::create([
                'courrier_id' => $request->courrier_id,
                'user_id' => auth()->id(),
                'contenu' => $request->contenu,
            ]);

            return redirect()->back()->with('success', 'Note ajoutée avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'ajout de la note : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $note = \App\Models\Note::findOrFail($id);
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $note = \App\Models\Note::findOrFail($id);
        return view('notes.edit', compact('note'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $note = \App\Models\Note::findOrFail($id);
        $note->update($request->all());
        return redirect()->route('notes.index')->with('success', 'Note mise à jour !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $note = \App\Models\Note::findOrFail($id);
        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Note supprimée !');
    }
}
