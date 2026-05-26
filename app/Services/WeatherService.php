<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    public function getWeather(string $city = 'Ludhiana')
    {
        // Cache the weather data for 30 minutes to avoid hitting API limits
        return Cache::remember("weather_{$city}", 1800, function () use ($city) {
            try {
                // 1. Get coordinates for the city using Open-Meteo Geocoding API
                $geoResponse = Http::timeout(5)->get('https://geocoding-api.open-meteo.com/v1/search', [
                    'name' => $city,
                    'count' => 1,
                    'language' => 'en',
                    'format' => 'json'
                ]);

                if (!$geoResponse->successful() || empty($geoResponse->json('results'))) {
                    throw new \Exception("Could not find coordinates for city: {$city}");
                }

                $location = $geoResponse->json('results')[0];
                $lat = $location['latitude'];
                $lon = $location['longitude'];
                $resolvedCity = $location['name'] . ', ' . ($location['admin1'] ?? $location['country']);

                // 2. Fetch weather using Open-Meteo Forecast API
                $weatherResponse = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m,surface_pressure',
                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,uv_index_max',
                    'timezone' => 'auto'
                ]);

                if (!$weatherResponse->successful()) {
                    throw new \Exception("Could not fetch weather data");
                }

                $data = $weatherResponse->json();

                return [
                    'success' => true,
                    'location' => $resolvedCity,
                    'current' => [
                        'temperature' => round($data['current']['temperature_2m']),
                        'humidity' => $data['current']['relative_humidity_2m'],
                        'feels_like' => round($data['current']['apparent_temperature']),
                        'wind_speed' => $data['current']['wind_speed_10m'],
                        'pressure' => $data['current']['surface_pressure'],
                        'weather_code' => $data['current']['weather_code'],
                        'condition' => $this->getWeatherDescription($data['current']['weather_code'])
                    ],
                    'daily' => [
                        'max_temp' => round($data['daily']['temperature_2m_max'][0]),
                        'min_temp' => round($data['daily']['temperature_2m_min'][0]),
                        'uv_index' => $data['daily']['uv_index_max'][0],
                    ]
                ];

            } catch (\Exception $e) {
                // Fallback: Demo weather data if API fails
                return [
                    'success' => true,
                    'location' => ucfirst($city) . ' (Demo Data)',
                    'current' => [
                        'temperature' => 29,
                        'humidity' => 62,
                        'feels_like' => 31,
                        'wind_speed' => 8,
                        'pressure' => 1008,
                        'weather_code' => 2,
                        'condition' => 'Partly cloudy',
                    ],
                    'daily' => [
                        'max_temp' => 33,
                        'min_temp' => 24,
                        'uv_index' => 7,
                    ],
                    'demo' => true,
                    'message' => 'Live weather data is unavailable. Showing demo data.'
                ];
            }
        });
    }

    private function getWeatherDescription(int $code): string
    {
        // WMO Weather interpretation codes (simplified)
        return match (true) {
            $code == 0 => 'Clear sky',
            $code >= 1 && $code <= 3 => 'Partly cloudy',
            $code >= 45 && $code <= 48 => 'Fog',
            $code >= 51 && $code <= 55 => 'Drizzle',
            $code >= 61 && $code <= 65 => 'Rain',
            $code >= 71 && $code <= 75 => 'Snow',
            $code >= 80 && $code <= 82 => 'Rain showers',
            $code >= 95 => 'Thunderstorm',
            default => 'Unknown'
        };
    }
}
