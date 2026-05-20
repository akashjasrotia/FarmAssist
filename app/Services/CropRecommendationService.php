<?php

namespace App\Services;

use App\Models\Crop;

class CropRecommendationService
{
    public function recommend(array $params)
    {
        $n = $params['n'] ?? 0;
        $p = $params['p'] ?? 0;
        $k = $params['k'] ?? 0;
        $ph = $params['ph'] ?? 0;
        $rainfall = $params['rainfall'] ?? 0;

        $crops = Crop::all();
        $recommendations = [];

        foreach ($crops as $crop) {
            $score = 0;
            $maxScore = 5;
            $reasons = [];

            // Nitrogen check
            if ($n >= $crop->min_n && $n <= $crop->max_n) {
                $score++;
                $reasons[] = "Nitrogen levels are optimal.";
            } elseif ($n < $crop->min_n) {
                $reasons[] = "Requires more Nitrogen.";
            }

            // Phosphorus check
            if ($p >= $crop->min_p && $p <= $crop->max_p) {
                $score++;
                $reasons[] = "Phosphorus levels are optimal.";
            }

            // Potassium check
            if ($k >= $crop->min_k && $k <= $crop->max_k) {
                $score++;
                $reasons[] = "Potassium levels are optimal.";
            }

            // pH check
            if ($ph >= $crop->min_ph && $ph <= $crop->max_ph) {
                $score++;
                $reasons[] = "Soil pH is ideal for this crop.";
            } else {
                $reasons[] = "Soil pH needs adjustment.";
            }

            // Rainfall check
            if ($rainfall >= $crop->min_rainfall && $rainfall <= $crop->max_rainfall) {
                $score++;
                $reasons[] = "Expected rainfall matches requirements.";
            }

            $matchPercentage = round(($score / $maxScore) * 100);

            if ($matchPercentage > 40) { // Only recommend if there's a reasonable match
                $recommendations[] = [
                    'crop' => [
                        'name' => $crop->crop_name ?? ($crop->name ?? 'Unknown'),
                        // Provide a simple emoji icon fallback to keep the UI lively
                        'icon' => $this->getIconForCrop($crop->crop_name ?? ''),
                        'description' => $crop->description ?? ''
                    ],
                    'match_percentage' => $matchPercentage,
                    'reasons' => array_slice($reasons, 0, 3) // Top 3 reasons
                ];
            }
        }

        // Sort by highest match percentage
        usort($recommendations, function ($a, $b) {
            return $b['match_percentage'] <=> $a['match_percentage'];
        });

        return [
            'success' => true,
            'recommendations' => $recommendations
        ];
    }

    private function getIconForCrop(string $name): string
    {
        $map = [
            'Wheat' => '🌾',
            'Rice' => '🌾',
            'Cotton' => '🧵',
            'Sugarcane' => '🍬',
            'Maize' => '🌽',
            'Potato' => '🥔',
            'Tomato' => '🍅',
            'Onion' => '🧅'
        ];

        foreach ($map as $k => $v) {
            if (stripos($name, $k) !== false) return $v;
        }

        return '🌱';
    }
}
