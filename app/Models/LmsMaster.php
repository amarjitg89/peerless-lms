<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LmsMaster extends Model
{
    use HasFactory;
    protected $table="lms_master";

    protected $fillable=[
        'lead_id',
        'mobile_number',
        'issue',
        'response',
        'remarks',
        'call_date',
        'created_by',
        'created_on',
        'ip_address',
        'created_from',
        'full_name',
        'calender_year',
        'max_curr_val',
        'email'
    ];

    public function setIssueAttribute($value)
    {
        $this->attributes['issue']=$this->cleanString($value);
    }
    public function setResponseAttribute($value)
    {
        $this->attributes['response']=$this->cleanString($value);
    }
    public function setRemarksAttribute($value)
    {
        $this->attributes['remarks']=$this->cleanString($value);
    }

    protected function cleanString($value)
    {
        // Strip HTML tags
        $value = strip_tags($value);
        // Remove special characters (adapt the pattern as needed)
        $toremove=array("!","@","#","$","%","^","*","(",")","_","<",">","~","`","+","{","}",";","[","]","|","?","/");
        $value=str_replace($toremove,'',$value);
        return $value;
    }
}
