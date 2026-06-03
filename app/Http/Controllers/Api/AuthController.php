<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Patient;
use App\Models\PatientId;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\Scorad;
use Illuminate\Support\Facades\Log;
use MailchimpTransactional\ApiClient;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
            'country' => 'required|string',
            'center' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'country' => $request->country,
            'center' => $request->center,
        ]);

        // Send welcome email with credentials
    try {
        $mailchimp = new ApiClient();
        $mailchimp->setApiKey(env('MAILCHIMP_TRANSACTIONAL_APIKEY'));

        $message = [
                    // "from_email" => "no-reply@medcon-me.com",
                    "from_email" => "info@qv.dermcare-trial.medcon.ae",
                    "subject" => "Welcome to Dermcare Trial 🎉",
                    "html" => "
                        <p>Hi {$user->name},</p>
                        <p>Welcome to our platform! 🎉</p>
                        <p><strong>Your login details:</strong></p>
                        <ul>
                            <li>Email: {$user->email}</li>
                            <li>Password: {$request->password}</li>
                        </ul>
                        <p>Click here to login: <a href='" . env('APP_URL') . "'>" . env('APP_URL') . "</a></p>
                        <br>
                        <p>NB: You can change or reset the password from the login page</p>
                        <br>
                        <p>Best Regards,<br>Dermcare Trial Team</p>
                    ",
                    "to" => [
                        [
                            "email" => $user->email,
                            "name" => $user->name,
                            "type" => "to"
                        ]
                    ]
                ];

        $response = $mailchimp->messages->send(["message" => $message]);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'User registered, but failed to send email',
            'error' => $e->getMessage(),
            'user' => $user
        ], 500);
    }

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ]);
    }



public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|string|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid email address',
        ], 400); // Unauthorized
    }

    if (! Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid password',
        ], 400);
    }

    // Create Sanctum token
    $token = $user->createToken('api-token')->plainTextToken;

    // Fetch all patient IDs for this user with related patient info
    // $patientData = PatientId::where('patient_id.user_id', $user->id)
    //     ->leftJoin('patients', 'patient_id.patient_code', '=', 'patients.patient_id')
    //     ->select(
    //         'patient_id.patient_code as patient_id',
    //         'patients.name as patient_name'
    //     )
    //     ->get()
    //     ->map(function ($row) {
    //         $shortName = null;
    //         if (!empty($row->patient_name)) {
    //             $parts = explode(' ', trim($row->patient_name));
    //             $first = strtoupper(substr($parts[0] ?? '', 0, 1));
    //             $second = strtoupper(substr($parts[1] ?? '', 0, 1));
    //             // $shortName = $first . $second;
    //             $shortName = $row->patient_name;
    //         }

    //         return [
    //             'patient_id' => $row->patient_id,
    //             'name' => $shortName, 
    //         ];
    //     });

    $patientData = PatientId::where('patient_id.user_id', $user->id)
        ->leftJoin('patients', 'patient_id.patient_code', '=', 'patients.patient_id')
        ->select(
            'patient_id.patient_code as patient_id',
            'patients.name as patient_name',
            'patients.followupprotocol',
            'patients.finalprotocol'
        )
        ->get()
        ->map(function ($row) {
            $shortName = null;
            if (!empty($row->patient_name)) {
                $parts = explode(' ', trim($row->patient_name));
                $first = strtoupper(substr($parts[0] ?? '', 0, 1));
                $second = strtoupper(substr($parts[1] ?? '', 0, 1));
                $shortName = $row->patient_name;
            }

            return [
                'patient_id'        => $row->patient_id,
                'name'              => $shortName,
                'followupprotocol'  => $row->followupprotocol,
                'finalprotocol'     => $row->finalprotocol,
            ];
        });

    return response()->json([
        'success' => true,
        'message' => 'Login successful',
        'user' => $user,
        'token' => $token,
        'patients' => $patientData
    ]);
}




public function resetPassword(Request $request)
{
    Log::info('SCORAD resetPassword API called', ['payload' => $request->all()]);
    try {
        $validated = $request->validate([
        'email' => 'required|email',
        'currentpassword' => 'required|string|min:6',
        'newpassword' => 'required|string|min:6',
        'confirmPassword' => 'required|string'
        // if you want confirm_password field from frontend
    ]);
        Log::info('Validation passed', ['validated' => $validated]);

       $user = User::where('email', $request->email)->first();

       if (!$user) {
        return response()->json([
            'message' => 'Invalid email or password'
        ], 400);
    }

    // Check current password
    if (!Hash::check($request->currentpassword, $user->password)) {
        return response()->json([
            'message' => 'Current password is incorrect'
        ], 400);
    }


    // Update password
    $user->password = Hash::make($request->newpassword);
    $user->save();

        return response()->json([
        'message' => 'Password updated successfully'
    ]);

    } catch (ValidationException $e) {
        Log::error('Validation failed', [
            'errors' => $e->errors(),
        ]);

        return response()->json([
            'message' => 'Validation error',
            'errors' => $e->errors(),
        ], 422);
    } catch (\Exception $e) {
        Log::error('Error in SCORAD Store API', [
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'message' => 'Failed to save SCORAD score',
            'error' => $e->getMessage(),
        ], 500);
    }
}


public function patientstore(Request $request, CloudinaryService $cloudinary)
{
    $validated = $request->validate([
        'user_id'       => 'required|exists:users,id',
        'patient_id'    => 'required|string',
        'name'          => 'required|string',
        'age'           => 'required|string',
        // 'dob'           => 'nullable|date',
        'gender'        => 'required|in:Male,Female,Other',
        'date_of_baseline'=> 'nullable|date',
        'consent'=>'nullable|string',
        'baseline_image1' => 'nullable|file|image|max:8048',
        'baseline_image2' => 'nullable|file|image|max:8048',
        'baseline_image3' => 'nullable|file|image|max:8048',
        'removed_urls'  => 'nullable|array',
        'medication'      => 'nullable|json',
        'other_medication'   => 'nullable|string',
        'other_medication_text' => 'nullable|string',
        'iga_score1'=> 'nullable|numeric',
        'pruritus_score1'=> 'nullable|numeric',
    ]);

    // First fetch or create patient
    $patient = Patient::firstOrNew([
        'user_id'    => $validated['user_id'],
        'patient_id' => $validated['patient_id'],
    ]);

    // Fill basic info
    $patient->name          = $validated['name'];
    $patient->age           = $validated['age'];
    // $patient->dob           = $validated['dob'];
    $patient->gender        = $validated['gender'];
    $patient->date_of_baseline= $validated['date_of_baseline'] ?? $patient->date_of_baseline;
    $patient->consent        = $validated['consent'];
    $patient->medication    = $validated['medication'];
    $patient->iga_score1 = $validated['iga_score1'] ?? $patient->iga_score1;
    $patient->pruritus_score1 = $validated['pruritus_score1'] ?? $patient->pruritus_score1;

    $otherMedication = $validated['other_medication'] ?? null;
    $otherMedicationText = $validated['other_medication_text'] ?? null;

    if ($otherMedication === 'Other (please provide information)') {
        $patient->othermedication = json_encode([
            'type' => $otherMedication,
            'details' => $otherMedicationText,
        ]);
    } else {
        $patient->othermedication = json_encode([
            'type' => $otherMedication,
            'details' => null,
        ]);
    }

    // Remove URLs from database fields if any
    if ($request->has('removed_urls')) {
        foreach ($request->removed_urls as $url) {
            foreach (['baseline_image1', 'baseline_image2', 'baseline_image3'] as $field) {
                if ($patient->$field === $url) {
                    $patient->$field = null;
                }
            }
        }
    }

    // Upload new images into first empty slots
    $imageFields = ['baseline_image1', 'baseline_image2', 'baseline_image3'];
    foreach ($imageFields as $field) {
        if ($request->hasFile($field)) {
            // If slot is already taken, find the next empty one
            foreach ($imageFields as $slot) {
                if (empty($patient->$slot)) {
                    $patient->$slot = $cloudinary->upload($request->file($field));
                    break;
                }
            }
        }
    }

    $patient->save();

    return response()->json([
        'success' => true,
        'data'    => $patient,
        'message' => 'Patient stored/updated successfully',
    ]);
}


public function updateVisit2Images(Request $request, CloudinaryService $cloudinary)
{
    $validated = $request->validate([
        'user_id'        => 'required|exists:users,id',
        'patient_id'     => 'required|string|exists:patients,patient_id',
        'date_of_followup' => 'nullable|date',
        'followupprotocol' => 'nullable|string',
        'followup_image1'  => 'nullable|file|image|max:8048',
        'followup_image2'  => 'nullable|file|image|max:8048',
        'followup_image3'  => 'nullable|file|image|max:8048',
        'removed_urls'   => 'nullable|array', 
        'iga_score2'=> 'nullable|numeric',
        'pruritus_score2'=> 'nullable|numeric',
    ]);

    // Fetch or create patient
    $patient = Patient::firstOrNew([
        'user_id'    => $validated['user_id'],
        'patient_id' => $validated['patient_id'],
    ]);

    $patient->followupprotocol        = $validated['followupprotocol'];
    $patient->iga_score2    = $validated['iga_score2'];
    $patient->pruritus_score2    = $validated['pruritus_score2'];
    // Update visit 2 date if given
    if (isset($validated['date_of_followup'])) {
        $patient->date_of_followup = $validated['date_of_followup'];
    }

    // Step 1: Remove URLs if provided
    if ($request->has('removed_urls')) {
        foreach ($request->removed_urls as $url) {
            foreach (['followup_image1', 'followup_image2', 'followup_image3'] as $field) {
                if ($patient->$field === $url) {
                    $patient->$field = null;
                }
            }
        }
    }

    // Step 2: Upload new images into the first available empty slot
    $imageFields = ['followup_image1', 'followup_image2', 'followup_image3'];
    foreach ($imageFields as $field) {
        if ($request->hasFile($field)) {
            foreach ($imageFields as $slot) {
                if (empty($patient->$slot)) {
                    $patient->$slot = $cloudinary->upload($request->file($field));
                    break;
                }
            }
        }
    }

    $patient->save();

    return response()->json([
        'success' => true,
        'data'    => $patient,
        'message' => 'Followup updated successfully',
    ]);
}

public function updateVisit3Images(Request $request, CloudinaryService $cloudinary)
{
    $validated = $request->validate([
        'user_id'        => 'required|exists:users,id',
        'patient_id'     => 'required|string|exists:patients,patient_id',
        'date_of_final' => 'nullable|date',
        'finalprotocol' => 'nullable|string',
        'final_image1'  => 'nullable|file|image|max:8048',
        'final_image2'  => 'nullable|file|image|max:8048',
        'final_image3'  => 'nullable|file|image|max:8048',
        'removed_urls'   => 'nullable|array', 
        'iga_score3'=> 'nullable|numeric',
        'pruritus_score3'=> 'nullable|numeric',
    ]);

    

    // Fetch or create patient
    $patient = Patient::firstOrNew([
        'user_id'    => $validated['user_id'],
        'patient_id' => $validated['patient_id'],
    ]);

    $patient->finalprotocol = $validated['finalprotocol'];
    $patient->iga_score3    = $validated['iga_score3'];
    $patient->pruritus_score3    = $validated['pruritus_score3'];
    // Update visit 2 date if given
    if (isset($validated['date_of_final'])) {
        $patient->date_of_final = $validated['date_of_final'];
    }

    // Step 1: Remove URLs if provided
    if ($request->has('removed_urls')) {
        foreach ($request->removed_urls as $url) {
            foreach (['final_image1', 'final_image2', 'final_image3'] as $field) {
                if ($patient->$field === $url) {
                    $patient->$field = null;
                }
            }
        }
    }

    // Step 2: Upload new images into the first available empty slot
    $imageFields = ['final_image1', 'final_image2', 'final_image3'];
    foreach ($imageFields as $field) {
        if ($request->hasFile($field)) {
            foreach ($imageFields as $slot) {
                if (empty($patient->$slot)) {
                    $patient->$slot = $cloudinary->upload($request->file($field));
                    break;
                }
            }
        }
    }

    $patient->save();

    return response()->json([
        'success' => true,
        'data'    => $patient,
        'message' => 'Final updated successfully',
    ]);
}


public function getPatientDetails(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'patient_id' => 'required|string|exists:patients,patient_id',
    ]);

    $patient = Patient::with([
        'scoradsV1', 'scoradsV2', 'scoradsV3',
        'dermV1', 'dermV2', 'dermV3',
        'childdermV1', 'childdermV2', 'childdermV3'
    ])
    ->where('user_id', $validated['user_id'])
    ->where('patient_id', $validated['patient_id'])
    ->first();

    if (!$patient) {
        return response()->json([
            'success' => false,
            'message' => 'Patient not found for this user.'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $patient,
    ]);
}


public function getVisitSummary(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
    ]);
    $user = User::find($validated['user_id']);
    // Count patients for visit 1 (date_of_visit1 is not null)
    $visit1Count = Patient::where('user_id', $validated['user_id'])
                          ->whereNotNull('date_of_baseline')
                          ->count();

    // Count patients for visit 2 (date_of_visit2 is not null)
    $visit2Count = Patient::where('user_id', $validated['user_id'])
                          ->whereNotNull('date_of_followup')
                          ->count();

    $visit3Count = Patient::where('user_id', $validated['user_id'])
                          ->whereNotNull('date_of_final')
                          ->count();

    return response()->json([
        'success' => true,
        'data' => [
            'visit1' => $visit1Count,
            'visit2' => $visit2Count,
            'visit3' => $visit3Count,
            'user' => $user,
            // 'total_patients' => $visit1Count + $visit2Count, // optional
        ],
    ]);
}

public function getVisitSummaryByCountry(Request $request)
{
    $validated = $request->validate([
        'country' => 'required|string|exists:users,country',
    ]);

    $country = $validated['country'];

    // Get all users in this country
    $usersInCountry = User::where('country', $country)->pluck('id'); // array of user_ids

    // Count patients for visit1 (date_of_baseline is not null)
    $visit1Count = Patient::whereIn('user_id', $usersInCountry)
                          ->whereNotNull('date_of_baseline')
                          ->count();

    // Count patients for visit2 (date_of_followup is not null)
    $visit2Count = Patient::whereIn('user_id', $usersInCountry)
                          ->whereNotNull('date_of_followup')
                          ->count();

    // Count patients for visit3 (date_of_final is not null)
    $visit3Count = Patient::whereIn('user_id', $usersInCountry)
                          ->whereNotNull('date_of_final')
                          ->count();

    return response()->json([
        'success' => true,
        'data' => [
            'visit1' => $visit1Count,
            'visit2' => $visit2Count,
            'visit3' => $visit3Count,
        ],
    ]);
}

public function getAllVisitSummary()
{
    $visit1Count = Patient::whereNotNull('date_of_baseline')->count();
    $visit2Count = Patient::whereNotNull('date_of_followup')->count();
    $visit3Count = Patient::whereNotNull('date_of_final')->count();

    // $users = User::all(['id', 'name', 'email']);
    $users = User::where('role', 'user')->get(['id', 'name', 'email','country']);
    return response()->json([
        'success' => true,
        'data' => [
            'visit1' => $visit1Count,
            'visit2' => $visit2Count,
            'visit3' => $visit3Count,
            'total_patients' => $visit1Count + $visit2Count + $visit3Count, // optional
            'users' => $users
        ],
    ]);
}




public function getAllVisit1Data()
{
    // Fetch all patients for Visit1
    $patients = Patient::whereNotNull('date_of_baseline')
        ->with([
            'user:id,name,email,country,center',       // Get the doctor/user details
            // 'patientIdRecord.scoradsV1',    // scorads_v1 via patient_id table
            // 'patientIdRecord.dermV1'        // derm_v1 via patient_id table
            'scoradsV1',
            'dermV1',
            'childdermV1'
        ])
        ->get([
            'id',
            'patient_id',
            'name',
            'age',
            'gender',
            'date_of_baseline',
            'baseline_image1',
            'baseline_image2',
            'baseline_image3',
            'user_id',
            'iga_score1',
            'pruritus_score1'
        ]);

    return response()->json([
        'success' => true,
        'data' => $patients
    ]);
}

public function getAllVisit2Data()
{
    // Fetch all patients for Visit1
    $patients = Patient::whereNotNull('date_of_followup')
        ->with([
            'user:id,name,email,country,center',       // Get the doctor/user details
            // 'patientIdRecord.scoradsV2',    // scorads_v1 via patient_id table
            // 'patientIdRecord.dermV2'        // derm_v1 via patient_id table
            'scoradsV2',
            'dermV2',
            'childdermV1'
        ])
        ->get([
            'id',
            'patient_id',
            'name',
            'age',
            'gender',
            'date_of_followup',
            'followup_image1',
            'followup_image2',
            'followup_image3',
            'user_id',
            'iga_score2',
            'pruritus_score2'
        ]);

    return response()->json([
        'success' => true,
        'data' => $patients
    ]);
}

public function getAllVisit3Data()
{
    // Fetch all patients for Visit1
    $patients = Patient::whereNotNull('date_of_final')
        ->with([
            'user:id,name,email',       // Get the doctor/user details
            // 'patientIdRecord.scoradsV2',    // scorads_v1 via patient_id table
            // 'patientIdRecord.dermV2'        // derm_v1 via patient_id table
            'scoradsV3',
            'dermV3',
            'childdermV1'
        ])
        ->get([
            'id',
            'patient_id',
            'name',
            'age',
            'gender',
            'date_of_final',
            'final_image1',
            'final_image2',
            'final_image3',
            'user_id',
            'iga_score3',
            'pruritus_score3'
        ]);

    return response()->json([
        'success' => true,
        'data' => $patients
    ]);
}

public function addNewPatients(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'new_patient_ids' => 'required|array|min:1',
            'new_patient_ids.*' => 'string',
            'reason' => 'required|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            foreach ($request->new_patient_ids as $patientCode) {
                PatientId::create([
                    'user_id' => $request->user_id,
                    'patient_code' => $patientCode,
                ]);
            }
            $user = User::find($request->user_id);
            $user->new_patient_reason = $request->reason;
            $user->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'New patients added successfully',
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Error adding patients',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateFollowupProtocol(Request $request)
{
    // Validate payload
    $validated = $request->validate([
        'user_id'         => 'required|exists:users,id',
        'patient_id'      => 'required|string|exists:patients,patient_id',
        'followupprotocol'=> 'required|string', // required if you want to force a value
    ]);

    // Fetch the patient
    $patient = Patient::where('user_id', $validated['user_id'])
                      ->where('patient_id', $validated['patient_id'])
                      ->first();

    if (!$patient) {
        return response()->json([
            'success' => false,
            'message' => 'Patient not found',
        ], 404);
    }

    // Update only the followupprotocol field
    $patient->followupprotocol = $validated['followupprotocol'];
    $patient->save();

    return response()->json([
        'success' => true,
        'data'    => $patient,
        'message' => 'Follow-up protocol updated successfully',
    ]);
}

public function updateFinalProtocol(Request $request)
{
    // Validate payload
    $validated = $request->validate([
        'user_id'         => 'required|exists:users,id',
        'patient_id'      => 'required|string|exists:patients,patient_id',
        'finalprotocol'=> 'required|string', // required if you want to force a value
    ]);

    // Fetch the patient
    $patient = Patient::where('user_id', $validated['user_id'])
                      ->where('patient_id', $validated['patient_id'])
                      ->first();

    if (!$patient) {
        return response()->json([
            'success' => false,
            'message' => 'Patient not found',
        ], 404);
    }

    // Update only the followupprotocol field
    $patient->finalprotocol = $validated['finalprotocol'];
    $patient->save();

    return response()->json([
        'success' => true,
        'data'    => $patient,
        'message' => 'finalprotocol updated successfully',
    ]);
}


}
