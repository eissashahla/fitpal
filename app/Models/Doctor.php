<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'specialization',
        'email',
        'phone',
        'rating',
        'experience',
        'patients_count',
        'about',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}