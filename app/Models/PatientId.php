<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientId extends Model
{
    protected $table = 'patient_id';
    protected $fillable = ['user_id', 'patient_code'];


    

}

