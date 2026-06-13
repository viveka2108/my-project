<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryMaster extends Model
{
    protected $fillable = ['country_name', 'country_code', 'region', 'status'];
}
