<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InpatientPayment extends Model
{
    use HasFactory;
    protected $table="inpatient_payment_details";

    protected $fillable=[
        'temp_ip_number',
        'ip_number',
        'paid_amount',
        'bill_head',        
        'type',
        'payment_mode',
        'transaction_id',
        'payment_date',
        'payment_status'
    ];

    public function PMaster()
    {
        return $this->belongsTo(InpatientMaster::class,'temp_ip_number','temp_inpat_id');
    }
    public function PDetails()
    {
        return $this->belongsTo(InpatientDetails::class,'temp_ip_number','temp_ip_number');
    }
}
