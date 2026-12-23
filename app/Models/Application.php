<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'name','phone','email','address','dob','gender','user_id'
    ];
}
