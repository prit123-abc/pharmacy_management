<?php

namespace App\Models;
use  Illuminate\Foundation\Auth\user As Authenticatable;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Database\Eloquent\Model;

class Admin extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];
}
