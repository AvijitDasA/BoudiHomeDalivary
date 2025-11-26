<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{

    protected $fillable = [
        'hotel_id',
        'name',
        'price_per_meal',
        'meal_time',
        'food_type',
        'active',
    ];

    // Relationship with Hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
