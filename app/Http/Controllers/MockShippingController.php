<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MockShippingController extends Controller
{
    public function calculate(Request $request)
    {
        $validated = $request->validate([

            'origin' => 'required|string',

            'destination' => 'required|string',

            'weight' => 'required|integer',

            'courier' => 'required|string',
        ]);

        $baseCost = 10000;

        $weightCost = $validated['weight'] * 2;

        return response()->json([

            'courier' => $validated['courier'],

            'service' => 'REG',

            'cost' => $baseCost + $weightCost,

            'etd' => '2 days',
        ]);
    }
}