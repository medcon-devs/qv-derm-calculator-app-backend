<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\ScoradController;
use App\Http\Controllers\Api\DermController;
use App\Http\Controllers\Api\ChildDermController;


// Auth Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/resetpassword', [AuthController::class, 'resetPassword']);
Route::post('/patients', [AuthController::class, 'patientstore']);
Route::post('/patients/visit2-images', [AuthController::class, 'updateVisit2Images']);
Route::post('/patients/visit3-images', [AuthController::class, 'updateVisit3Images']);
Route::post('/patients/details', [AuthController::class, 'getPatientDetails']);
Route::post('/getVisitSummary', [AuthController::class, 'getVisitSummary']);
Route::post('/getVisitSummaryByCountry', [AuthController::class, 'getVisitSummaryByCountry']);
Route::get('/getAllVisitSummary', [AuthController::class, 'getAllVisitSummary']);
Route::get('/getAllVisit1Data', [AuthController::class, 'getAllVisit1Data']);
Route::get('/getAllVisit2Data', [AuthController::class, 'getAllVisit2Data']);
Route::get('/getAllVisit3Data', [AuthController::class, 'getAllVisit3Data']);
Route::post('/addNewPatients', [AuthController::class, 'addNewPatients']);
Route::post('/updateFollowupProtocol', [AuthController::class, 'updateFollowupProtocol']);
Route::post('/updateFinalProtocol', [AuthController::class, 'updateFinalProtocol']);




Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']); 
    Route::post('/scorad', [ScoradController::class, 'store']); // Save
    Route::get('/scorad/{patient_id}', [ScoradController::class, 'getByPatient']); // Retrieve
    Route::put('/scorad/{id}', [ScoradController::class, 'update']);

    Route::post('/derm', [DermController::class, 'store']); // Save
    Route::get('/derm/{patient_id}', [DermController::class, 'getByPatient']); // Retrieve
    Route::put('/derm/{id}', [DermController::class, 'update']);

    Route::post('/childderm', [ChildDermController::class, 'store']); // Save
    Route::get('/childderm/{patient_id}', [ChildDermController::class, 'getByPatient']); // Retrieve
    Route::put('/childderm/{id}', [ChildDermController::class, 'update']);
    
});

Route::get('/test', function() {
    return ['message' => 'API is working'];
});
