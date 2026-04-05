<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TieUp extends Model
{
    use HasFactory;
    protected $table="tie_up_form";

    protected $fillable=[
        'comp_name',
        'contact_prsn_name',
        'designation',
        'email_id',
        'phone_number',
        'address',
        'details',
        'description'
    ];
}
