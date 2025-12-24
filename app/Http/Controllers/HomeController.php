<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Default to quarter finals
        return $this->showPhase('quarter-finals');
    }

    public function showPhase($phase = 'quarter-finals')
    {
        // Validate phase
        $validPhases = ['quarter-finals', 'semi-finals', 'final'];
        
        if (!in_array($phase, $validPhases)) {
            $phase = 'quarter-finals';
        }

        return view('phases.' . $phase, [
            'phase' => $phase,
            'phaseName' => $this->getPhaseName($phase)
        ]);
    }

    private function getPhaseName($phase)
    {
        $names = [
            'quarter-finals' => 'Quarter Finals',
            'semi-finals' => 'Semi Finals',
            'final' => 'Final'
        ];

        return $names[$phase] ?? 'Quarter Finals';
    }
}
