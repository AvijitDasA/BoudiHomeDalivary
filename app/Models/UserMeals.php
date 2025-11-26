<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserMeals extends Model
{
    //
    protected $fillable = [
        'user_id',
        'meal_date',
        'day_off',
        'night_off',
        'food_type',
        'day_meal_id',
        'night_meal_id',
    ];

    public function dayMeal()
    {
        return $this->hasOne(Meal::class,'id','day_meal_id');
    }
    public function nightMeal()
    {
        return $this->hasOne(Meal::class,'id','night_meal_id');
    }

    public function scopeuserMeal($query, $user_id)
    {
        return $query->where('user_id', $user_id);
    }
}
