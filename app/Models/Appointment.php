<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $table="appointment_master";

    protected $fillable=[
        'temp_id',
        'max_inc_value',
        'phone_number',
        'appointment_date',
        'doctor_name',
        'dept',
        'patient_name',
        'booking_amount',
        'transaction_id',
        'payment_date',
        'payment_status',
        'patient_type',
        'status',
        'created_on',
        'uhid_no',
        'step3'
    ];

    /* public function Patient()
    {
        return $this->belongsTo(Patient::class,'temp_id','temp_id');
    } */
}
