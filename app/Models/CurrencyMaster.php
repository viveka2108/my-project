<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CurrencyMaster extends Model
{
    protected $fillable = ['currency_name', 'currency_code', 'symbol', 'exchange_rate', 'is_active', 'status'];
}
