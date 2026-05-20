<?php

namespace App\Services;

class FertilizerCalculationService
{
    // Standard NPK requirements (kg/ha) for crops
    private $cropRequirements = [
        'Wheat' => ['n' => 120, 'p' => 60, 'k' => 40],
        'Rice' => ['n' => 100, 'p' => 50, 'k' => 50],
        'Sugarcane' => ['n' => 250, 'p' => 100, 'k' => 100],
        'Cotton' => ['n' => 120, 'p' => 60, 'k' => 60],
        'Maize' => ['n' => 120, 'p' => 60, 'k' => 40],
    ];

    public function calculate(string $crop, float $soilN, float $soilP, float $soilK, float $landSize, string $unit)
    {
        $requirements = $this->cropRequirements[$crop] ?? ['n' => 100, 'p' => 50, 'k' => 50];

        // 1. Calculate deficit in kg/ha
        // We assume the user inputs their soil test value. If soil test is higher than req, deficit is 0.
        $nDeficit = max(0, $requirements['n'] - $soilN);
        $pDeficit = max(0, $requirements['p'] - $soilP);
        $kDeficit = max(0, $requirements['k'] - $soilK);

        // Convert deficit to the required unit (acre or hectare)
        $multiplier = strtolower($unit) === 'acres' ? 0.404686 : 1; // 1 acre = 0.404686 hectares
        
        $nDeficitUnit = $nDeficit * $multiplier * $landSize;
        $pDeficitUnit = $pDeficit * $multiplier * $landSize;
        $kDeficitUnit = $kDeficit * $multiplier * $landSize;

        // 2. Calculate Fertilizer Quantities
        // DAP provides 46% P and 18% N
        // Urea provides 46% N
        // MOP provides 60% K

        $dapNeeded = 0;
        $ureaNeeded = 0;
        $mopNeeded = 0;

        // First fulfill Phosphorus using DAP
        if ($pDeficitUnit > 0) {
            $dapNeeded = ($pDeficitUnit / 46) * 100;
        }

        // DAP also provides Nitrogen. Deduct it from Nitrogen deficit.
        $nFromDap = ($dapNeeded * 18) / 100;
        $remainingNDeficit = max(0, $nDeficitUnit - $nFromDap);

        // Fulfill remaining Nitrogen using Urea
        if ($remainingNDeficit > 0) {
            $ureaNeeded = ($remainingNDeficit / 46) * 100;
        }

        // Fulfill Potassium using MOP
        if ($kDeficitUnit > 0) {
            $mopNeeded = ($kDeficitUnit / 60) * 100;
        }

        return [
            'success' => true,
            'crop' => $crop,
            'land_size' => $landSize,
            'unit' => $unit,
            'dap_kg' => round($dapNeeded, 1),
            'urea_kg' => round($ureaNeeded, 1),
            'mop_kg' => round($mopNeeded, 1)
        ];
    }
}
