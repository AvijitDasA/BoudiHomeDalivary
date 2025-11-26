<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = ['name','location','description'];

    public function meals()
    {
        return $this->hasMany(Meal::class);
    }
}
