<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [
            ['name' => 'United States', 'country_code' => 'USA', 'group_name' => 'A', 'fifa_ranking' => 11],
            ['name' => 'Canada', 'country_code' => 'CAN', 'group_name' => 'A', 'fifa_ranking' => 48],
            ['name' => 'Mexico', 'country_code' => 'MEX', 'group_name' => 'A', 'fifa_ranking' => 15],
            ['name' => 'Brazil', 'country_code' => 'BRA', 'group_name' => 'B', 'fifa_ranking' => 3],
            ['name' => 'Argentina', 'country_code' => 'ARG', 'group_name' => 'B', 'fifa_ranking' => 1],
            ['name' => 'France', 'country_code' => 'FRA', 'group_name' => 'C', 'fifa_ranking' => 2],
            ['name' => 'England', 'country_code' => 'ENG', 'group_name' => 'C', 'fifa_ranking' => 4],
            ['name' => 'Spain', 'country_code' => 'ESP', 'group_name' => 'D', 'fifa_ranking' => 8],
            ['name' => 'Germany', 'country_code' => 'GER', 'group_name' => 'D', 'fifa_ranking' => 16],
            ['name' => 'Japan', 'country_code' => 'JPN', 'group_name' => 'E', 'fifa_ranking' => 18],
            ['name' => 'Morocco', 'country_code' => 'MAR', 'group_name' => 'F', 'fifa_ranking' => 13],
            ['name' => 'Portugal', 'country_code' => 'POR', 'group_name' => 'F', 'fifa_ranking' => 9],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}
