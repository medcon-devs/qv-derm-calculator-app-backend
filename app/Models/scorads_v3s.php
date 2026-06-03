<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class scorads_v3s extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'patient_id',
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
        'score'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }
}
