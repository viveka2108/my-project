<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KilnMaster extends Model
{
    protected $fillable = ['kiln_name', 'zones', 'operating_limits'];
}
