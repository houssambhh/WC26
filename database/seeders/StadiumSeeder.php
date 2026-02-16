<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Stadium;

class StadiumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stadiums = [
            [
                'name' => 'MetLife Stadium',
                'city' => 'East Rutherford',
                'country' => 'USA',
                'capacity' => 82500,
                'latitude' => 40.8135,
                'longitude' => -74.0745,
            ],
            [
                'name' => 'AT&T Stadium',
                'city' => 'Arlington',
                'country' => 'USA',
                'capacity' => 80000,
                'latitude' => 32.7473,
                'longitude' => -97.0945,
            ],
            [
                'name' => 'SoFi Stadium',
                'city' => 'Inglewood',
                'country' => 'USA',
                'capacity' => 70000,
                'latitude' => 33.9535,
                'longitude' => -118.3393,
            ],
            [
                'name' => 'Lumen Field',
                'city' => 'Seattle',
                'country' => 'USA',
                'capacity' => 69000,
                'latitude' => 47.5952,
                'longitude' => -122.3316,
            ],
            [
                'name' => 'Gillette Stadium',
                'city' => 'Foxborough',
                'country' => 'USA',
                'capacity' => 66429,
                'latitude' => 42.0909,
                'longitude' => -71.2643,
            ],
            [
                'name' => 'Estadio Azteca',
                'city' => 'Mexico City',
                'country' => 'Mexico',
                'capacity' => 87000,
                'latitude' => 19.3029,
                'longitude' => -99.1504,
            ],
            [
                'name' => 'BC Place',
                'city' => 'Vancouver',
                'country' => 'Canada',
                'capacity' => 54000,
                'latitude' => 49.2767,
                'longitude' => -123.1056,
            ],
        ];

        foreach ($stadiums as $stadium) {
            Stadium::create($stadium);
        }
    }
}
