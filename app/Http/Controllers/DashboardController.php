<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Deadline;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Récupérer les projets de l'utilisateur
        $projects = $user->projects()->with('owner')->get();
        
        // Récupérer les deadlines à venir
        $upcomingDeadlines = $user->deadlines()
            ->where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact('projects', 'upcomingDeadlines'));
    }
}