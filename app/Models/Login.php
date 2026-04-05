<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Login extends Model
{
    use HasFactory;

    protected $table="lms_admin_login_master";

    protected $fillable=
    [
        'username',
        'password',
        'usertype',
        'org_password',
        'active'
];
}
