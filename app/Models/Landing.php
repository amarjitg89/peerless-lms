<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Landing extends Model
{
    use HasFactory;

    protected $table="landing_page_master";

    protected $fillable=[
        'full_name',
        'email_id',
        'mobile_number',
        'dept_name',
        'doct_name',
        'age',
        'appoint_date',
        'recieved_from',
        'source',
        'medium',
        'campaign',
        'content',
        'status',
        'last_remark'
    ];
}
