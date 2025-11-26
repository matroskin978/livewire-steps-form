<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{

    protected $fillable = [
        'name',
        'lastname',
        'dob',
        'country',
        'city',
        'state',
        'zip',
        'phone',
        'email',
        'salary',
    ];

}
