<?php

namespace App\Services;

class DiseasePredictionService
{
    protected $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    public function predict(string $crop, string $city)
    {
        // 1. Get live weather data
        $weatherData = $this->weatherService->getWeather($city);

        if (!$weatherData['success']) {
            return [
                'success' => false,
                'message' => 'Could not fetch weather data for the specified city. Disease prediction requires live meteorology.'
            ];
        }

        $temp = $weatherData['current']['temperature'];
        $humidity = $weatherData['current']['humidity'];

        // 2. Base algorithm logic for genuine disease prediction
        $predictions = [];

        if (strtolower($crop) === 'wheat') {
            // Wheat Rust (Puccinia spp.): Thrives in 15-25 C and High Humidity (>70%)
            $rustRisk = 'Low';
            if ($temp >= 15 && $temp <= 25 && $humidity >= 70) {
                $rustRisk = 'High';
            } elseif ($humidity >= 60) {
                $rustRisk = 'Medium';
            }
            $predictions[] = [
                'disease' => 'Wheat Rust (Stripe/Leaf)',
                'risk' => $rustRisk,
                'reason' => "Current temp ({$temp}°C) and humidity ({$humidity}%) " . ($rustRisk == 'High' ? 'are ideal for fungal spores to germinate.' : 'do not heavily favor spore germination.')
            ];

            // Powdery Mildew: Thrives in 15-22 C and lower humidity is okay, but high humidity spreads it
            $mildewRisk = ($temp >= 15 && $temp <= 22 && $humidity > 60) ? 'Medium' : 'Low';
            $predictions[] = [
                'disease' => 'Powdery Mildew',
                'risk' => $mildewRisk,
                'reason' => "Requires mild temperatures. Current temp: {$temp}°C."
            ];
        } 
        elseif (strtolower($crop) === 'rice') {
            // Rice Blast: Thrives in 25-28 C and High Humidity (>85%)
            $blastRisk = 'Low';
            if ($temp >= 25 && $temp <= 30 && $humidity >= 85) {
                $blastRisk = 'High';
            } elseif ($temp >= 20 && $humidity >= 75) {
                $blastRisk = 'Medium';
            }
            $predictions[] = [
                'disease' => 'Rice Blast',
                'risk' => $blastRisk,
                'reason' => "Current temp ({$temp}°C) and humidity ({$humidity}%) " . ($blastRisk == 'High' ? 'create a highly conducive environment for Pyricularia oryzae.' : 'are not optimal for the pathogen.')
            ];

            // Bacterial Leaf Blight: Thrives in 25-34 C and High Humidity
            $blightRisk = ($temp >= 25 && $humidity >= 80) ? 'Medium' : 'Low';
            $predictions[] = [
                'disease' => 'Bacterial Leaf Blight',
                'risk' => $blightRisk,
                'reason' => "Driven by high heat and moisture."
            ];
        }
        elseif (strtolower($crop) === 'cotton') {
            // Cotton Leaf Curl Virus: Vector (whitefly) thrives in hot dry weather
            $curlRisk = ($temp >= 30 && $humidity < 60) ? 'High' : 'Low';
            $predictions[] = [
                'disease' => 'Cotton Leaf Curl Virus (CLCuV)',
                'risk' => $curlRisk,
                'reason' => "Whitefly vectors thrive in hot ({$temp}°C) and dry conditions."
            ];
        }
        else {
            // Generic Fallback
            $fungalRisk = ($humidity > 75) ? 'High' : 'Low';
            $predictions[] = [
                'disease' => 'Generic Fungal Infections',
                'risk' => $fungalRisk,
                'reason' => "Fungi generally thrive in humidity > 75%. Current: {$humidity}%."
            ];
        }

        return [
            'success' => true,
            'crop' => $crop,
            'location' => $weatherData['location'],
            'current_weather' => [
                'temperature' => $temp,
                'humidity' => $humidity
            ],
            'predictions' => $predictions
        ];
    }
}
