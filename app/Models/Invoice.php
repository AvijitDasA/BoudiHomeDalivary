<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['user_id','month','total_price','details'];
    protected $casts = ['details' => 'array'];
}
