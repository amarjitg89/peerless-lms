<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InpatientMaster extends Model
{
    use HasFactory;
    protected $table="inpatient_master";

    protected $fillable=[
        'temp_inpat_id',
        'ip_number',
        'mobile_number',
        'pat_name',
        'doc_name',
        'age',
        'total_paid',
        'total_charge',
        'amount_to_pay',
        'admission_date',
        'service_amount',
        'bed_number',
        'status'
    ];
}
