<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Crop;

class CropSeeder extends Seeder
{
    public function run(): void
    {
        $crops = [
            [
                'crop_name' => 'Wheat',
                'crop_type' => 'Cereal',
                'season' => 'Rabi',
                'soil_type' => 'Loamy',
                'description' => 'A staple crop requiring cool weather during early growth and warm, dry weather during ripening.',
                'min_n' => 80, 'max_n' => 140,
                'min_p' => 30, 'max_p' => 70,
                'min_k' => 30, 'max_k' => 70,
                'min_ph' => 6.0, 'max_ph' => 7.5,
                'min_rainfall' => 200, 'max_rainfall' => 600,
                'image' => 'wheat.jpg'
            ],
            [
                'crop_name' => 'Rice',
                'crop_type' => 'Cereal',
                'season' => 'Kharif',
                'soil_type' => 'Clayey',
                'description' => 'A water-intensive crop that thrives in hot and humid conditions.',
                'min_n' => 90, 'max_n' => 160,
                'min_p' => 40, 'max_p' => 90,
                'min_k' => 40, 'max_k' => 90,
                'min_ph' => 5.5, 'max_ph' => 7.0,
                'min_rainfall' => 800, 'max_rainfall' => 2000,
                'image' => 'rice.jpg'
            ],
            [
                'crop_name' => 'Cotton',
                'crop_type' => 'Fiber',
                'season' => 'Kharif',
                'soil_type' => 'Black Soil',
                'description' => 'A major cash crop requiring high temperature and moderate rainfall.',
                'min_n' => 80, 'max_n' => 150,
                'min_p' => 20, 'max_p' => 60,
                'min_k' => 40, 'max_k' => 80,
                'min_ph' => 6.0, 'max_ph' => 8.0,
                'min_rainfall' => 300, 'max_rainfall' => 1200,
                'image' => 'cotton.jpg'
            ],
            [
                'crop_name' => 'Sugarcane',
                'crop_type' => 'Cash Crop',
                'season' => 'Annual',
                'soil_type' => 'Deep Rich Loam',
                'description' => 'A long-duration crop that requires high nutrient input and steady irrigation.',
                'min_n' => 120, 'max_n' => 250,
                'min_p' => 40, 'max_p' => 120,
                'min_k' => 80, 'max_k' => 200,
                'min_ph' => 6.0, 'max_ph' => 8.0,
                'min_rainfall' => 800, 'max_rainfall' => 2000,
                'image' => 'sugarcane.jpg'
            ],
            [
                'crop_name' => 'Maize',
                'crop_type' => 'Cereal',
                'season' => 'Kharif',
                'soil_type' => 'Well-drained Loam',
                'description' => 'A versatile crop grown in various climates, needing well-drained soil.',
                'min_n' => 80, 'max_n' => 160,
                'min_p' => 30, 'max_p' => 80,
                'min_k' => 30, 'max_k' => 90,
                'min_ph' => 5.5, 'max_ph' => 7.5,
                'min_rainfall' => 400, 'max_rainfall' => 1200,
                'image' => 'maize.jpg'
            ],
        ];

        foreach ($crops as $crop) {
            Crop::create($crop);
        }
    }
}
