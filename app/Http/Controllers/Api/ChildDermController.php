<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\child_derm_v1s;
use App\Models\child_derm_v2s;
use App\Models\child_derm_v3s;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class ChildDermController extends Controller
{

    public function store(Request $request)
{
    Log::info('Child Derm resetPassword API called');
    $validated = $request->validate([
        'patient_id' => 'required|string',
        'scratchy_1' => 'required|string',
        'embarrassed_2' => 'required|string',
        'friendships_3' => 'required|string',
        'special_clothes_4' => 'required|string',
        'going_out_5' => 'required|string',
        'swimming_6' => 'required|string',
        'last_week_7' => 'required|string',
        'school_work_7_1' => 'nullable|string|required_without:holiday_7_2',
        'holiday_7_2' => 'nullable|string|required_without:school_work_7_1',
        'teasing_8' => 'required|string',
        'sleep_9' => 'required|string',
        'treatment_10' => 'required|string',
        'score' => 'required|numeric',
        'visit' => 'required|integer|in:1,2,3',
    ]);
    
    Log::info('Validation passed', ['validated' => $validated]);
    $validated['user_id'] = auth()->id(); // automatically take logged-in user
    Log::info('Child Derm resetPassword API called', ['payload' => $validated]);

    $modelClass = null;
    switch ($validated['visit']) {
        case 1:
            $modelClass = child_derm_v1s::class;
            break;
        case 2:
            $modelClass = child_derm_v2s::class;
            break;
        case 3:
            $modelClass = child_derm_v3s::class;
            break;
        default:
            return response()->json(['message' => 'Invalid visit value'], 400);
    }
    
    unset($validated['visit']);

    $childderm = $modelClass::create($validated);

    return response()->json([
        'message' => 'Child DLQI score saved successfully',
        'data' => $childderm,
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
            $model = child_derm_v1s::class;
            break;
        case 2:
            $model = child_derm_v2s::class;
            break;
        case 3:
            $model = child_derm_v3s::class;
            break;
        default:
            return response()->json(['error' => 'Invalid visit'], 400);
    }


        $childderm = $model::where('patient_id', $patient_id)
        ->where('user_id', Auth::id())
        ->get();

        return response()->json([
            'patient_id' => $patient_id,
            'derm'    => $childderm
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
            $model = child_derm_v1s::class;
            break;
        case 2:
            $model = child_derm_v2s::class;
            break;
        case 3:
            $model = child_derm_v3s::class;
            break;
        default:
            return response()->json(['error' => 'Invalid visit'], 400);
    }

        $childderm = $model::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $childderm->update($request->only([
            'scratchy_1',
            'embarrassed_2',
            'friendships_3',
            'special_clothes_4',
            'going_out_5',
            'swimming_6',
            'last_week_7',
            'school_work_7_1',
            'holiday_7_2',
            'teasing_8',
            'sleep_9',
            'treatment_10',
            'score',
        ]));

        return response()->json([
            'message' => 'Child DLQI updated successfully',
            'data'    => $childderm
        ]);
    }
}
