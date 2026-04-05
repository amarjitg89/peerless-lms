<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InpatientDetails extends Model
{
    use HasFactory;
    protected $table="inpatient_details";

    protected $fillable=[
        'temp_ip_number',
        'ip_number',
        'bill_srl',
        'bill_amount',
        'paid_amount',
        'bill_head',
        'type',
        'payment_mode',
        'transaction_id',
        'payment_date',
        'payment_status'
    ];
}
