<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->projects()->with('owner')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'color' => $validated['color'],
            'owner_id' => auth()->id(),
        ]);

        // Ajouter l'utilisateur au projet avec le rôle owner
        $project->users()->attach(auth()->id(), ['role' => 'owner']);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet créé avec succès !');
    }

    public function show(Project $project)
    {
        // Vérifier que l'utilisateur fait partie du projet
        if (!$project->users->contains(auth()->id())) {
            abort(403);
        }

        $project->load(['epics', 'sprints', 'tasks.assignedUser', 'users']);
        
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        if (!$project->users->contains(auth()->id())) {
            abort(403);
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if (!$project->users->contains(auth()->id())) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet modifié avec succès !');
    }

    public function destroy(Project $project)
    {
        if ($project->owner_id !== auth()->id()) {
            abort(403);
        }

        $project->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Projet supprimé avec succès !');
    }
}