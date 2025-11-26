<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UserMealSelection extends Model
{
    protected $fillable = ['user_id','hotel_id','meal_id','date'];

    public function meal() { return $this->belongsTo(Meal::class); }
    public function user() { return $this->belongsTo(User::class); }
}
