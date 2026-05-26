<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WeatherService;
use App\Services\MarketPriceService;
use App\Services\CropRecommendationService;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function weather(Request $request, WeatherService $weatherService)
    {
        $city = $request->query('city', 'Ludhiana'); // Default city
        $weatherData = $weatherService->getWeather($city);
        
        return view('pages.weather', compact('weatherData', 'city'));
    }

    public function crops()
    {
        return view('pages.crops');
    }

    public function apiRecommendCrop(Request $request, CropRecommendationService $cropService)
    {
        // Accept either detailed numeric inputs OR simplified friendly inputs.
        $data = $request->all();

        // If user provided the old numeric inputs, validate and use them.
        if ($request->has(['n','p','k','ph','rainfall'])) {
            $validated = $request->validate([
                'n' => 'required|numeric',
                'p' => 'required|numeric',
                'k' => 'required|numeric',
                'ph' => 'required|numeric',
                'rainfall' => 'required|numeric',
            ]);

            return response()->json($cropService->recommend($validated));
        }

        // Otherwise accept friendly inputs and map them to numeric estimates.
        $validated = $request->validate([
            'soil_type' => 'nullable|string',
            'fertility' => 'nullable|string',
            'ph_category' => 'nullable|string',
            'rainfall' => 'nullable|numeric',
            'land_size' => 'nullable|numeric',
        ]);

        // Map friendly values to approximate numeric NPK/pH ranges.
        $fertilityMap = [
            'low' => ['n'=>40,'p'=>20,'k'=>20],
            'medium' => ['n'=>90,'p'=>60,'k'=>60],
            'high' => ['n'=>150,'p'=>90,'k'=>90],
        ];

        $phMap = [
            'acidic' => 5.5,
            'neutral' => 6.5,
            'alkaline' => 8.0,
        ];

        $n = 90; $p = 60; $k = 60; $ph = 6.5; $rainfall = $validated['rainfall'] ?? 200;

        if (!empty($validated['fertility']) && isset($fertilityMap[$validated['fertility']])) {
            $map = $fertilityMap[$validated['fertility']];
            $n = $map['n']; $p = $map['p']; $k = $map['k'];
        }

        if (!empty($validated['ph_category']) && isset($phMap[$validated['ph_category']])) {
            $ph = $phMap[$validated['ph_category']];
        }

        $payload = [
            'n' => $n,
            'p' => $p,
            'k' => $k,
            'ph' => $ph,
            'rainfall' => $rainfall,
        ];

        return response()->json($cropService->recommend($payload));
    }

    public function market(Request $request, MarketPriceService $marketService)
    {
        $state = $request->query('state', 'Punjab');
        
        $marketData = $marketService->getPrices($state);

        return view('pages.market', compact('marketData', 'state'));
    }

    public function apiCalculateFertilizer(Request $request, \App\Services\FertilizerCalculationService $service)
    {
        $validated = $request->validate([
            'crop' => 'required|string',
            'soil_n' => 'required|numeric',
            'soil_p' => 'required|numeric',
            'soil_k' => 'required|numeric',
            'land_size' => 'required|numeric',
            'unit' => 'required|string',
        ]);

        return response()->json($service->calculate(
            $validated['crop'],
            $validated['soil_n'],
            $validated['soil_p'],
            $validated['soil_k'],
            $validated['land_size'],
            $validated['unit']
        ));
    }

    public function fertilizer()
    {
        return view('pages.fertilizer');
    }

    public function disease()
    {
        return view('pages.disease');
    }

    public function apiPredictDisease(Request $request, \App\Services\DiseasePredictionService $service)
    {
        $validated = $request->validate([
            'crop' => 'required|string',
            'city' => 'required|string',
        ]);

        return response()->json($service->predict($validated['crop'], $validated['city']));
    }

    public function schemes()
    {
        $service = app(\App\Services\SchemeService::class);
        $data = $service->fetchSchemes();

        return view('pages.schemes', ['schemesData' => $data]);
    }
}
