<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class SchemeService
{
    public function fetchSchemes(): array
    {
        $apiUrl = env('SCHEMES_API_URL');
        $apiKey = env('SCHEMES_API_KEY');

        // Cache key to avoid hitting API on every request
        $cacheKey = 'gov_schemes_live';

        return Cache::remember($cacheKey, 3600, function () use ($apiUrl, $apiKey) {
            // If no API configured, return fallback list
            if (empty($apiUrl)) {
                return [
                    'is_live' => false,
                    'items' => $this->fallbackSchemes()
                ];
            }

            try {
                $params = [];
                if (!empty($apiKey)) $params['api-key'] = $apiKey;

                $response = Http::timeout(6)->get($apiUrl, $params);

                if ($response->successful()) {
                    $data = $response->json();

                    // Normalize different possible shapes
                    $records = $data['records'] ?? $data['data'] ?? $data['schemes'] ?? $data;

                    // If it's an associative object and not an array of items, try to extract
                    if (!is_array($records)) {
                        return ['is_live' => false, 'items' => $this->fallbackSchemes()];
                    }

                    $items = array_map(function ($row) {
                        // Try common field names
                        $title = $row['title'] ?? $row['scheme_name'] ?? $row['name'] ?? ($row['schemeTitle'] ?? 'Untitled Scheme');
                        $description = $row['description'] ?? $row['summary'] ?? $row['detail'] ?? '';
                        $url = $row['url'] ?? $row['link'] ?? $row['website'] ?? ($row['scheme_url'] ?? '#');
                        $category = $row['category'] ?? $row['type'] ?? '';

                        return [
                            'title' => $title,
                            'description' => $description,
                            'url' => $url,
                            'category' => $category,
                        ];
                    }, array_values($records));

                    return ['is_live' => true, 'items' => $items];
                }
            } catch (\Exception $e) {
                \Log::warning('SchemeService: failed to fetch schemes - ' . $e->getMessage());
            }

            return ['is_live' => false, 'items' => $this->fallbackSchemes()];
        });
    }

    private function fallbackSchemes(): array
    {
        return [
            [
                'title' => 'Pradhan Mantri Fasal Bima Yojana (PMFBY)',
                'description' => 'Comprehensive insurance cover against failure of the crop, helping in stabilizing the income of farmers.',
                'url' => 'https://pmfby.gov.in/',
                'category' => 'Insurance'
            ],
            [
                'title' => 'PM KUSUM Scheme',
                'description' => 'Financial assistance for installing solar agriculture pumps and for solarization of existing pumps.',
                'url' => 'https://pmkusum.gov.in/',
                'category' => 'Subsidy & Tech'
            ],
            [
                'title' => 'Soil Health Card Scheme',
                'description' => 'Provides information to farmers on nutrient status of their soil along with recommendations.',
                'url' => 'https://soilhealth.dac.gov.in/',
                'category' => 'Resource Access'
            ],
            [
                'title' => 'Kisan Credit Card (KCC)',
                'description' => 'Provides timely and adequate credit support from the banking system to farmers.',
                'url' => 'https://www.kisancreditcard.com/',
                'category' => 'Finance'
            ]
        ];
    }
}
