<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MarketPriceService
{
    private $basePrices = [
        'Wheat' => 2275,
        'Rice' => 3100,
        'Cotton' => 6620,
        'Tomato' => 1500,
        'Potato' => 1200,
        'Onion' => 2000,
        'Maize' => 2090,
        'Mustard' => 5650,
        'Sugarcane' => 315, // per quintal
        'Soyabean' => 4600
    ];

    public function getPrices(string $state = 'Punjab')
    {
        $apiKey = env('MARKET_API_KEY');

        $mode = (!empty($apiKey) && $apiKey !== 'your_api_key_here') ? 'live' : 'simulated';
        $cacheKey = "market_prices_{$state}_{$mode}";

        return Cache::remember($cacheKey, 3600, function () use ($state, $apiKey) {
            
            if (!empty($apiKey) && $apiKey !== 'your_api_key_here') {
                try {
                    $response = Http::timeout(5)->get('https://api.data.gov.in/resource/9ef84268-d588-465a-a308-a864a43d0070', [
                        'api-key' => $apiKey,
                        'format' => 'json',
                        'filters[state]' => $state,
                        'limit' => 20
                    ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        if (!empty($data['records'])) {
                            return $this->formatSuccessResponse($data['records'], $state, false);
                        }
                    } else {
                        \Log::warning('MarketPriceService: API responded with status ' . $response->status());
                    }
                } catch (\Exception $e) {
                    \Log::warning('MarketPriceService: API request failed - ' . $e->getMessage());
                }
            }

            return $this->generateSimulatedData($state);
        });
    }

    private function generateSimulatedData($state)
    {
        $records = [];
        $mandis = [
            'Punjab' => ['Ludhiana', 'Amritsar', 'Patiala', 'Jalandhar', 'Bathinda'],
            'Haryana' => ['Karnal', 'Hisar', 'Panipat', 'Ambala', 'Rohtak'],
            'Maharashtra' => ['Pune', 'Nashik', 'Nagpur', 'Aurangabad', 'Solapur'],
            'Gujarat' => ['Ahmedabad', 'Surat', 'Rajkot', 'Vadodara', 'Bhavnagar']
        ];

        $stateMandis = $mandis[$state] ?? ['Central Market 1', 'Central Market 2', 'Regional Market'];
        
        $today = date('d/m/Y');

        foreach (array_rand($this->basePrices, 5) as $cropKey) {
            $base = $this->basePrices[$cropKey];
            
            for ($i = 0; $i < rand(1, 3); $i++) {
                $mandi = $stateMandis[array_rand($stateMandis)];
                
                $variance = $base * (rand(-15, 15) / 100);
                $modal = round($base + $variance);
                $min = round($modal * 0.95);
                $max = round($modal * 1.05);

                $records[] = [
                    'commodity' => $cropKey,
                    'market' => $mandi,
                    'district' => $mandi,
                    'min_price' => $min,
                    'max_price' => $max,
                    'modal_price' => $modal,
                    'arrival_date' => $today
                ];
            }
        }
        usort($records, fn($a, $b) => $a['commodity'] <=> $b['commodity']);

        return $this->formatSuccessResponse($records, $state, true);
    }

    private function formatSuccessResponse($records, $state, $isSimulated)
    {
        $modalPrices = array_column($records, 'modal_price');
        $avgPrice = count($modalPrices) > 0 ? array_sum($modalPrices) / count($modalPrices) : 0;

        $commodities = array_column($records, 'commodity');
        $topCommodity = '';
        if (count($commodities) > 0) {
            $counts = array_count_values($commodities);
            arsort($counts);
            $topCommodity = array_key_first($counts);
        }

        $trend = (rand(0, 1) === 1) ? 'up' : 'down';
        $trendPercentage = rand(10, 50) / 10;

        return [
            'success' => true,
            'is_simulated' => $isSimulated,
            'overview' => [
                'top_commodity' => $topCommodity,
                'avg_price' => round($avgPrice),
                'trend' => $trend,
                'trend_percentage' => round($trendPercentage, 1)
            ],
            'records' => array_map(function($record) {
                return [
                    'commodity' => $record['commodity'] ?? 'Unknown',
                    'market' => $record['market'],
                    'district' => $record['district'],
                    'min_price' => $record['min_price'],
                    'max_price' => $record['max_price'],
                    'modal_price' => $record['modal_price'],
                    'date' => $record['arrival_date']
                ];
            }, $records)
        ];
    }
}
