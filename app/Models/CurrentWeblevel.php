<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrentWeblevel extends Model
{
    use HasFactory;
    protected $table="current_doctorwise_weblevel";

    protected $fillable=[
        'doctor_id',
        'dept',
        'appointment_date',
        'current_level',
        'created_on',
        'updated_on'
    ];
}
