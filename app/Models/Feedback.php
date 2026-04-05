<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;
    protected $table="feedback_form";

    protected $fillable=[
        'full_name',
        'mail_id',
        'contact',
        'service',
        'rank',
        'subject',
        'message'
    ];
}
