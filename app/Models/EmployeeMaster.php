<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeMaster extends Model
{
    protected $fillable = [
        'employee_name',
        'department',
        'payroll_role',
        'contact',
    ];
}
