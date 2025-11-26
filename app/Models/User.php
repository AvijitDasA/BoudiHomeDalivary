<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
        'hotel_id',
        'meal_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function mealSelections()
    {
        return $this->hasMany(UserMealSelection::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function meals()
    {
        return $this->hasMany(Meal::class,'hotel_id','id');
    }
    public function customerMeals()
    {
        return $this->hasOne(Meal::class,'id','meal_id');
    }
    public function scopeUserrole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopegetCustomers($query, $hotel_id)
    {
        return $query->where('hotel_id', $hotel_id);
    }
}
