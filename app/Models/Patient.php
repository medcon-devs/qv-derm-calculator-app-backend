<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'patient_id',
        'name',
        'age',
        'dob',
        'gender',
        'consent',
        'medication',
        'othermedication',
        'followupprotocol',
        'finalprotocol',
        'date_of_baseline',
        'date_of_followup',
        'date_of_final',
        'baseline_image1',
        'baseline_image2',
        'baseline_image3',
        'followup_image1',
        'followup_image2',
        'followup_image3',
        'final_image1',
        'final_image2',
        'final_image3',
        'reminder_sent',
        'iga_score1',
        'pruritus_score1',
        'iga_score2',
        'pruritus_score2',
        'iga_score3',
        'pruritus_score3'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function scoradsV1()
    // {
    //     return $this->hasOne(scorads_v1s::class, 'patient_id', 'patient_id');
    // }

    // public function dermV1()
    // {
    //     return $this->hasOne(derm_v1s::class, 'patient_id', 'patient_id');
    // }

public function scoradsV1()
{
    return $this->hasOne(scorads_v1s::class, 'patient_id', 'id');
}

public function dermV1()
{
    return $this->hasOne(derm_v1s::class, 'patient_id', 'id');
}

public function childdermV1()
{
    return $this->hasOne(child_derm_v1s::class, 'patient_id', 'id');
}

public function scoradsV2()
{
    return $this->hasOne(scorads_v2s::class, 'patient_id', 'id');
}

public function dermV2()
{
    return $this->hasOne(derm_v2s::class, 'patient_id', 'id');
}


public function childdermV2()
{
    return $this->hasOne(child_derm_v2s::class, 'patient_id', 'id');
}

public function scoradsV3()
{
    return $this->hasOne(scorads_v3s::class, 'patient_id', 'id');
}

public function dermV3()
{
    return $this->hasOne(derm_v3s::class, 'patient_id', 'id');
}

public function childdermV3()
{
    return $this->hasOne(child_derm_v3s::class, 'patient_id', 'id');
}
    // public function patientIdRecord()
    // {
    //     return $this->hasOne(PatientId::class, 'patient_code', 'id');
    //     // localKey 'id' from patients table, foreignKey 'patient_id' in patient_id table
    // }

}
