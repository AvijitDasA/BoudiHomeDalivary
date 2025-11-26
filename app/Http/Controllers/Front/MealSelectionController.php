<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Models\UserMeals;

class MealSelectionController extends Controller
{
    //
    // public function store(Request $request, Hotel $hotel)
    // {
    //     $request->validate([
    //         'meal_ids' => 'required|array',
    //         'date' => 'required|date',
    //     ]);

    //     $user = $request->user();
    //     foreach($request->meal_ids as $mealId){
    //         UserMealSelection::updateOrCreate(
    //             ['user_id'=>$user->id,'meal_id'=>$mealId,'date'=>$request->date],
    //             ['hotel_id'=>$hotel->id]
    //         );
    //     }

    //     return back()->with('success','Meals selected for '.$request->date);
    // }
    public function toggle(Request $request){
        $request->validate([
            'meal_date' => 'required|date',
            'meal_type' => 'required|in:day,night',
            'status'    => 'required|boolean',
        ]);

        $off = UserMeals::firstOrCreate([
            'user_id' => auth()->id(),
            'meal_date' => $request->meal_date,
        ]);

        if ($request->meal_type == 'day') {
            $off->day_off = $request->status;
        } else {
            $off->night_off = $request->status;
        }

        $off->save();

        return response()->json(['success' => true]);

    }
    public function change(Request $request)
    {
        $off = UserMeals::firstOrCreate([
            'user_id'   => auth()->id(),
            'meal_date' => $request->meal_date,
        ]);

        // Day Meal
        if ($request->has('daymeal')) {
            $off->day_off = 1;
            $off->day_meal_id = $request->day_meal_id;
        } else {
            $off->day_off = 0;
            $off->day_meal_id = null;
        }

        // Night Meal
        if ($request->has('nightmeal')) {
            $off->night_off = 1;
            $off->night_meal_id = $request->night_meal_id;
        } else {
            $off->night_off = 0;
            $off->night_meal_id = null;
        }

        $off->save();

        return back()->with('success', 'Meal updated successfully!');
    }

}
