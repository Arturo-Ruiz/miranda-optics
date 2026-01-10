<?php

namespace App\Http\Controllers;

use App\Models\DayRate;
use Illuminate\Http\Request;

class DayRateController extends Controller
{
    /**
     * Display the edit form for the single day rate record.
     */
    public function index()
    {
        $dayRate = DayRate::firstOrFail();
        
        return view('day_rate.index', compact('dayRate'));
    }

    /**
     * Update the day rate.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'value' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ]);

        $dayRate = DayRate::firstOrFail();
        $dayRate->update([
            'value' => $validated['value'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tasa del día actualizada exitosamente.',
            'dayRate' => $dayRate
        ]);
    }
}
