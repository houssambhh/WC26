<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Category 1 - Premium',
                'description' => 'Best seats in the stadium with VIP access',
                'price_multiplier' => 1.0,
            ],
            [
                'name' => 'Category 2 - Standard',
                'description' => 'Good seats with clear view',
                'price_multiplier' => 0.5,
            ],
            [
                'name' => 'Category 3 - Economy',
                'description' => 'Budget-friendly option',
                'price_multiplier' => 0.2,
            ],
        ];

        // This would be used if you had a ticket_categories table
        // For now, categories are hardcoded in the tickets table
    }
}
