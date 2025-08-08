<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    // Affiche la liste des idées (vue: ideas.show)
    public function show()
    {
        if (Auth::user()->role === 'admin') {
            $ideas = Idea::with('user')->latest()->get();
        } else {
            $ideas = Idea::where('user_id', Auth::id())
                         ->latest()
                         ->get();
        }

        return view('ideas.show', compact('ideas'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('ideas.create');
    }

    // Enregistre une nouvelle idée
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Idea::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(),
            'is_validated' => false, // Assure que la nouvelle idée est non validée par défaut
        ]);

        return redirect()->route('ideas.show')->with('success', 'Idée créée avec succès.');
    }

    // Affiche le formulaire d'édition
    public function edit(Idea $idea)
    {
        if ($idea->user_id !== Auth::id()) {
            return redirect()->route('ideas.show')->with('error', 'Vous n\'avez pas la permission de modifier cette idée.');
        }

        return view('ideas.edit', compact('idea'));
    }

    // Met à jour une idée
    public function update(Request $request, Idea $idea)
    {
        if ($idea->user_id !== Auth::id()) {
            return redirect()->route('ideas.show')->with('error', 'Vous n\'avez pas la permission de modifier cette idée.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $idea->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('ideas.show')->with('success', 'Idée mise à jour avec succès.');
    }

    // Supprime une idée
    public function destroy(Idea $idea)
    {
        if ($idea->user_id !== Auth::id()) {
            return redirect()->route('ideas.show')->with('error', 'Vous n\'êtes pas autorisé à supprimer cette idée.');
        }

        $idea->delete();

        return redirect()->route('ideas.show')->with('success', 'Idée supprimée avec succès.');
    }

    // Liste des idées pour admin
    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('ideas.show')->with('error', 'Accès refusé.');
        }

        $ideas = Idea::with('user')->latest()->get();

        return view('admin.mideas', compact('ideas'));
    }

    // Affiche le détail d'une idée
    public function showDetail(Idea $idea)
    {
        return view('ideas.details', compact('idea'));
    }

    // Valide une idée (accessible uniquement par admin)
    public function validateIdea($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('admin.ideas.index')->with('error', 'Accès refusé. Vous devez être admin pour valider une idée.');
        }

        $idea = Idea::findOrFail($id);
        $idea->is_validated = true;
        $idea->save();

        return redirect()->route('admin.ideas.index')->with('success', 'Idée validée avec succès.');
    }
}
