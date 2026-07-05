<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
    'employee_id',
    'name',
    'email',
    'department',
    'position',
    'salary',
    'gender',
    'start_date',
    'status',
    'phone',
    'location',
    'profile',
    ];
}
