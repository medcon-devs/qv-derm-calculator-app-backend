<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\derm_v1s;
use App\Models\derm_v2s;
use App\Models\derm_v3s;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class DermController extends Controller
{

    public function store(Request $request)
{
    Log::info('Derm resetPassword API called');
    $validated = $request->validate([
        'patient_id' => 'required|string',
        'painful_stinging_1' => 'required|string',
        'self_conscious_2' => 'required|string',
        'shopping_3' => 'required|string',
        'clothes_4' => 'required|string',
        'social_leisure_5' => 'required|string',
        'sport_6' => 'required|string',
        'last_week_7' => 'required|string',
        'working_studying_7_1' => 'nullable|string',
        'partner_relatives_8' => 'required|string',
        'sexual_difficulties_9' => 'required|string',
        'treatment_10' => 'required|string',
        'score' => 'required|numeric',
        'visit' => 'required|integer|in:1,2,3',
    ]);
    
    Log::info('Validation passed', ['validated' => $validated]);
    $validated['user_id'] = auth()->id(); // automatically take logged-in user
    Log::info('SCORAD resetPassword API called', ['payload' => $validated]);

    $modelClass = null;
    switch ($validated['visit']) {
        case 1:
            $modelClass = derm_v1s::class;
            break;
        case 2:
            $modelClass = derm_v2s::class;
            break;
        case 3:
            $modelClass = derm_v3s::class;
            break;
        default:
            return response()->json(['message' => 'Invalid visit value'], 400);
    }
    
    unset($validated['visit']);

    $derm = $modelClass::create($validated);

    return response()->json([
        'message' => 'Derm score saved successfully',
        'data' => $derm,
    ]);
}


    /**
     * Get all SCORAD records for a patient
     */
    public function getByPatient($patient_id, Request $request)
    {
        $visit = (int) $request->query('visit', 1);

        switch ($visit) {
        case 1:
            $model = derm_v1s::class;
            break;
        case 2:
            $model = derm_v2s::class;
            break;
        case 3:
            $model = derm_v3s::class;
            break;
        default:
            return response()->json(['error' => 'Invalid visit'], 400);
    }


        $derm = $model::where('patient_id', $patient_id)
        ->where('user_id', Auth::id())
        ->get();

        return response()->json([
            'patient_id' => $patient_id,
            'derm'    => $derm
        ]);
    }

    /**
     * Update SCORAD record
     */
    public function update(Request $request, $id)
    {
        $visit = (int) $request->input('visit', 1);

        switch ($visit) {
        case 1:
            $model = derm_v1s::class;
            break;
        case 2:
            $model = derm_v2s::class;
            break;
        case 3:
            $model = derm_v3s::class;
            break;
        default:
            return response()->json(['error' => 'Invalid visit'], 400);
    }

        $derm = $model::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $derm->update($request->only([
            'painful_stinging_1',
            'self_conscious_2',
            'shopping_3',
            'clothes_4',
            'social_leisure_5',
            'sport_6',
            'last_week_7',
            'working_studying_7_1',
            'partner_relatives_8',
            'sexual_difficulties_9',
            'treatment_10',
            'score',
        ]));

        return response()->json([
            'message' => 'Derm updated successfully',
            'data'    => $derm
        ]);
    }
}
