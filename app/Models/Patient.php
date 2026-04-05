<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $table="patients_master";

    protected $fillable=[
        'temp_id',
        'prefix',
        'full_name',
        'date_of_birth',
        'sex',
        'mobile_number',
        'uhid_no'
        
    ];

    
}
