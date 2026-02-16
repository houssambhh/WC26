<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Phase;

class PhaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phases = [
            [
                'name' => 'Group Stage',
                'slug' => 'group-stage',
                'description' => 'Initial group matches where teams compete within their groups.',
                'start_date' => '2026-06-11',
                'end_date' => '2026-06-28',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Round of 16',
                'slug' => 'round-of-16',
                'description' => 'First knockout round featuring the top two teams from each group.',
                'start_date' => '2026-06-29',
                'end_date' => '2026-07-02',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Quarter Finals',
                'slug' => 'quarter-finals',
                'description' => 'Eight teams compete for a place in the semi-finals.',
                'start_date' => '2026-07-04',
                'end_date' => '2026-07-06',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Semi Finals',
                'slug' => 'semi-finals',
                'description' => 'Four teams compete for a place in the final.',
                'start_date' => '2026-07-09',
                'end_date' => '2026-07-10',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Final',
                'slug' => 'final',
                'description' => 'The championship match to determine the World Cup winner.',
                'start_date' => '2026-07-19',
                'end_date' => '2026-07-19',
                'order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($phases as $phase) {
            Phase::create($phase);
        }
    }
}
