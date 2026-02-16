<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Matche;
use App\Models\Team;
use App\Models\Stadium;
use App\Models\Phase;

class MatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some sample data
        $teams = Team::all();
        $stadiums = Stadium::all();
        $phases = Phase::all();

        // Create sample matches for quarter finals
        $quarterFinalPhase = $phases->where('slug', 'quarter-finals')->first();
        
        if ($quarterFinalPhase && $teams->count() >= 8 && $stadiums->count() >= 4) {
            $matches = [
                [
                    'team1_id' => $teams[0]->id, // USA
                    'team2_id' => $teams[1]->id, // Canada
                    'stadium_id' => $stadiums[0]->id, // MetLife Stadium
                    'phase_id' => $quarterFinalPhase->id,
                    'match_date' => '2026-07-04 19:00:00',
                    'price_category_1' => 1200.00,
                    'price_category_2' => 600.00,
                    'price_category_3' => 250.00,
                ],
                [
                    'team1_id' => $teams[2]->id, // Mexico
                    'team2_id' => $teams[3]->id, // Brazil
                    'stadium_id' => $stadiums[1]->id, // AT&T Stadium
                    'phase_id' => $quarterFinalPhase->id,
                    'match_date' => '2026-07-04 22:00:00',
                    'price_category_1' => 1000.00,
                    'price_category_2' => 500.00,
                    'price_category_3' => 200.00,
                ],
                [
                    'team1_id' => $teams[4]->id, // Argentina
                    'team2_id' => $teams[5]->id, // France
                    'stadium_id' => $stadiums[2]->id, // SoFi Stadium
                    'phase_id' => $quarterFinalPhase->id,
                    'match_date' => '2026-07-05 19:00:00',
                    'price_category_1' => 1500.00,
                    'price_category_2' => 750.00,
                    'price_category_3' => 300.00,
                ],
                [
                    'team1_id' => $teams[6]->id, // England
                    'team2_id' => $teams[7]->id, // Spain
                    'stadium_id' => $stadiums[3]->id, // Lumen Field
                    'phase_id' => $quarterFinalPhase->id,
                    'match_date' => '2026-07-05 22:00:00',
                    'price_category_1' => 1100.00,
                    'price_category_2' => 550.00,
                    'price_category_3' => 225.00,
                ],
            ];

            foreach ($matches as $match) {
                Matche::create($match);
            }
        }

        // Create sample matches for semi finals
        $semiFinalPhase = $phases->where('slug', 'semi-finals')->first();
        
        if ($semiFinalPhase && $teams->count() >= 4) {
            $semiFinalMatches = [
                [
                    'team1_id' => $teams[0]->id, // USA
                    'team2_id' => $teams[3]->id, // Brazil
                    'stadium_id' => $stadiums[0]->id, // MetLife Stadium
                    'phase_id' => $semiFinalPhase->id,
                    'match_date' => '2026-07-09 19:00:00',
                    'price_category_1' => 1800.00,
                    'price_category_2' => 900.00,
                    'price_category_3' => 400.00,
                ],
                [
                    'team1_id' => $teams[4]->id, // Argentina
                    'team2_id' => $teams[6]->id, // England
                    'stadium_id' => $stadiums[1]->id, // AT&T Stadium
                    'phase_id' => $semiFinalPhase->id,
                    'match_date' => '2026-07-10 19:00:00',
                    'price_category_1' => 2000.00,
                    'price_category_2' => 1000.00,
                    'price_category_3' => 450.00,
                ],
            ];

            foreach ($semiFinalMatches as $match) {
                Matche::create($match);
            }
        }

        // Create final match
        $finalPhase = $phases->where('slug', 'final')->first();
        
        if ($finalPhase && $teams->count() >= 2) {
            $finalMatch = [
                'team1_id' => $teams[3]->id, // Brazil
                'team2_id' => $teams[4]->id, // Argentina
                'stadium_id' => $stadiums[0]->id, // MetLife Stadium
                'phase_id' => $finalPhase->id,
                'match_date' => '2026-07-19 19:00:00',
                'price_category_1' => 5000.00,
                'price_category_2' => 2500.00,
                'price_category_3' => 1000.00,
            ];

            Match::create($finalMatch);
        }
    }
}
