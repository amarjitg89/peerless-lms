<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadLog extends Model
{
    use HasFactory;
    protected $table="lead_log_master";

    protected $fillable=[
        'phone_number',
        'issue',
        'responce',
        'remarks',
        'created_by',
        'created_on'
    ];

    public function setIssueAttribute($value)
    {
        $this->attributes['issue']=$this->cleanString($value);
    }
    public function setResponceAttribute($value)
    {
        $this->attributes['responce']=$this->cleanString($value);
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
