<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\scorads_v1s;
use App\Models\scorads_v2s;
use App\Models\scorads_v3s;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ScoradController extends Controller
{

    public function store(Request $request)
{
    $validated = $request->validate([
        'patient_id' => 'required|string',
        'head_and_neck' => 'required|integer',
        'upper_limbs_left' => 'required|integer',
        'upper_limbs_right' => 'required|integer',
        'lower_limbs_left' => 'required|integer',
        'lower_limbs_right' => 'required|integer',
        'anterior_trunk' => 'required|integer',
        'back' => 'required|integer',
        'genitals' => 'required|integer',
        'redness' => 'required|integer',
        'swelling' => 'required|integer',
        'oozing_crusting' => 'required|integer',
        'scratch_marks' => 'required|integer',
        'skin_thickening' => 'required|integer',
        'dryness' => 'required|integer',
        'itch' => 'required|integer',
        'sleeplessness' => 'required|integer',
        'score' => 'required|numeric',
        'visit' => 'required|integer|in:1,2,3',
    ]);

    $validated['user_id'] = auth()->id(); // automatically take logged-in user

    // $scorad = scorads_v1s::create($validated);

    $modelClass = null;
    switch ($validated['visit']) {
        case 1:
            $modelClass = scorads_v1s::class;
            break;
        case 2:
            $modelClass = scorads_v2s::class;
            break;
        case 3:
            $modelClass = scorads_v3s::class;
            break;
        default:
            return response()->json(['message' => 'Invalid visit value'], 400);
    }

    // Remove visit from validated array if you don't want to store it in DB
    unset($validated['visit']);

    $scorad = $modelClass::create($validated);

    return response()->json([
        'message' => 'SCORAD score saved successfully',
        'data' => $scorad,
    ]);
}

// public function store(Request $request)
// {
//     Log::info('SCORAD Store API called', ['payload' => $request->all()]);

//     try {
//         $validated = $request->validate([
//             'patient_id' => 'required|string',
//             'head_and_neck' => 'required|integer',
//             'upper_limbs_left' => 'required|integer',
//             'upper_limbs_right' => 'required|integer',
//             'lower_limbs_left' => 'required|integer',
//             'lower_limbs_right' => 'required|integer',
//             'anterior_trunk' => 'required|integer',
//             'back' => 'required|integer',
//             'genitals' => 'required|integer',
//             'redness' => 'required|integer',
//             'swelling' => 'required|integer',
//             'oozing_crusting' => 'required|integer',
//             'scratch_marks' => 'required|integer',
//             'skin_thickening' => 'required|integer',
//             'dryness' => 'required|integer',
//             'itch' => 'required|integer',
//             'sleeplessness' => 'required|integer',
//             'score' => 'required|numeric',
//         ]);
//         Log::info('Validation passed', ['validated' => $validated]);

//         $validated['user_id'] = auth()->id();

//         $scorad = scorads_v1s::create($validated);

//         return response()->json([
//             'message' => 'SCORAD score saved successfully',
//             'data' => $scorad,
//         ]);
//     } catch (ValidationException $e) {
//         Log::error('Validation failed', [
//             'errors' => $e->errors(),
//         ]);

//         return response()->json([
//             'message' => 'Validation error',
//             'errors' => $e->errors(),
//         ], 422);
//     } catch (\Exception $e) {
//         Log::error('Error in SCORAD Store API', [
//             'error' => $e->getMessage(),
//         ]);

//         return response()->json([
//             'message' => 'Failed to save SCORAD score',
//             'error' => $e->getMessage(),
//         ], 500);
//     }
// }


    /**
     * Get all SCORAD records for a patient
     */
    public function getByPatient($patient_id, Request $request)
    {
        $visit = (int) $request->query('visit', 1); // default 1 if not passed

    switch ($visit) {
        case 1:
            $model = scorads_v1s::class;
            break;
        case 2:
            $model = scorads_v2s::class;
            break;
        case 3:
            $model = scorads_v3s::class;
            break;
        default:
            return response()->json(['error' => 'Invalid visit'], 400);
    }

        $scorad = $model::where('patient_id', $patient_id)
        ->where('user_id', Auth::id())
        ->get();

        return response()->json([
            'patient_id' => $patient_id,
            'scorad'    => $scorad
        ]);
    }

    /**
     * Update SCORAD record
     */
    public function update(Request $request, $id)
    {

        $visit = (int) $request->input('visit', 1); // default to visit 1 if not passed

    switch ($visit) {
        case 1:
            $model = scorads_v1s::class;
            break;
        case 2:
            $model = scorads_v2s::class;
            break;
        case 3:
            $model = scorads_v3s::class;
            break;
        default:
            return response()->json(['error' => 'Invalid visit'], 400);
    }

        $scorad = $model::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $scorad->update($request->only([
            'head_and_neck',
            'upper_limbs_left',
            'upper_limbs_right',
            'lower_limbs_left',
            'lower_limbs_right',
            'anterior_trunk',
            'back',
            'genitals',
            'redness',
            'swelling',
            'oozing_crusting',
            'scratch_marks',
            'skin_thickening',
            'dryness',
            'itch',
            'sleeplessness',
            'score',
        ]));

        return response()->json([
            'message' => 'SCORAD updated successfully',
            'data'    => $scorad
        ]);
    }
}
