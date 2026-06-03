<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class derm_v3s extends Model
{
    protected $fillable = [
        'user_id',
        'patient_id',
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
        'score'
    ];
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }
}
