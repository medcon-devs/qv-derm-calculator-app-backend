<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'country',
        'center',
        'password',
        'role',
        'new_patient_reason'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted()
{
    static::created(function ($user) {
        // Split name (assume "First Last")
        $parts = explode(' ', $user->name);
        $firstInitial = strtoupper(substr($parts[0] ?? '', 0, 1));
        $lastInitial  = strtoupper(substr($parts[1] ?? '', 0, 1));

        // Generate 20 patient codes
        for ($i = 1; $i <= 20; $i++) {
            $code = sprintf("QV-%s%s-%03d", $firstInitial, $lastInitial, $i);
            \App\Models\PatientId::create([
                'user_id' => $user->id,
                'patient_code' => $code,
            ]);
        }
    });
}


}
