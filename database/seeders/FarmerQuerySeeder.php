<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FarmerQuerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $farmer = \App\Models\User::where('email', 'john@farmer.com')->first();

        if ($farmer) {
            \App\Models\FarmerQuery::create([
                'user_id' => $farmer->id,
                'title' => 'Leaves turning yellow on my wheat crop',
                'description' => 'I noticed that the bottom leaves of my wheat crop are turning yellow and drying up. Is this a nitrogen deficiency or a disease?',
                'status' => 'open',
            ]);

            \App\Models\FarmerQuery::create([
                'user_id' => $farmer->id,
                'title' => 'Best fertilizer for Maize in Kharif season',
                'description' => 'What is the recommended NPK ratio for maize planting next month?',
                'status' => 'resolved',
            ]);
        }
    }
}
