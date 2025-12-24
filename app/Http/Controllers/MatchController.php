<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatchController extends Controller
{
    /**
     * Liste des matchs disponibles.
     */
    public function index()
    {
        // Exemple de données statiques pour commencer.
        $matches = [
            [
                'id' => 1,
                'teams' => 'Maroc vs Sénégal',
                'date' => '2026-01-15',
                'stadium' => 'Stade de Casablanca',
            ],
        ];

        return view('matches', compact('matches'));
    }

    /**
     * Détails d'un match (pour l’instant, un exemple statique).
     */
    public function show()
    {
        $match = [
            'id' => 1,
            'teams' => 'Maroc vs Sénégal',
            'date' => '2026-01-15',
            'stadium' => 'Stade de Casablanca',
            'price' => 250,
            'description' => 'Match d’ouverture de la World Cup 26.',
        ];

        return view('match-details', compact('match'));
    }
}


