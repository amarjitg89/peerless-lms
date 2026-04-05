<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentRequest extends Model
{
    use HasFactory;
    protected $table="appoint_request_master";
    protected $fillable=[
        'full_name',
        'email',
        'mobile_number',
        'age',
        'gender',
        'city',
        'state',
        'country',
        'pincode',
        'dept_name',
        'doc_id',
        'preff_date1',
        'preff_date2'
        
    ];

    public function Doctor()
    {
        return $this->belongsTo(Doctor::class,'doc_id','doc_id');
    }
}
