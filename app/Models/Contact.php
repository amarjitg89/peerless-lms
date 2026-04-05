<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $table="contact_us";

    protected $fillable=[
        'full_name',
        'email_id',
        'mobile_number',
        'subject',
        'message',
        'recieved_from'

    ];
}
