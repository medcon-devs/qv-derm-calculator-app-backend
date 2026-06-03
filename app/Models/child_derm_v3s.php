<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class child_derm_v3s extends Model
{
    protected $fillable = [
        'user_id',
        'patient_id',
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
        'score'
    ];
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }
}
