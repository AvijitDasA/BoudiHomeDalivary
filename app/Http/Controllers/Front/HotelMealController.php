<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;

use App\Models\Meal;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HotelMealController extends Controller
{
    public function index($hotel)
    {
        $meals = Meal::where('hotel_id', $hotel)->get();

        return view('hotel.meals.index', compact('meals', 'hotel'));
    }

    public function create($hotel)
    {
        return view('hotel.meals.create', compact('hotel'));
    }

    public function store(Request $request, $hotel)
    {
        $validated = $request->validate([
            'name'           => 'required|string',
            'price_per_meal' => 'required|numeric',
            'meal_time'      => 'required|in:breakfast,lunch,dinner',
            'food_type'      => 'required|in:veg,non-veg,meat,fish,egg',
            'active'         => 'required|boolean',
        ]);

        Meal::create([
            'hotel_id'       => $hotel,   // ✔ hotel ID
            'name'           => $validated['name'],
            'price_per_meal' => $validated['price_per_meal'],
            'meal_time'      => $validated['meal_time'],
            'food_type'      => $validated['food_type'],
            'active'         => $validated['active'],
        ]);

        return redirect()
            ->route('meals.index', $hotel)
            ->with('success', 'Meal created successfully!');
    }


    public function edit($hotel, Meal $meal)
    {
        return view('hotel.meals.edit', compact('meal', 'hotel'));
    }

    public function update(Request $request, $hotelId, $mealId)
    {
        // Validate input
        $request->validate([
            'name'       => 'required|string|max:255',
            'price_per_meal'=> 'required',
            'meal_time'  => 'required|in:breakfast,lunch,dinner',
            'food_type'  => 'required|in:veg,non-veg',
            'active'     => 'required|boolean',
        ]);

        // Find meal
        $meal = Meal::where('hotel_id', $hotelId)->findOrFail($mealId);

        // Update fields
        $meal->update([
            'name'       => $request->name,
            'price_per_meal'       => $request->price_per_meal,
            'meal_time'  => $request->meal_time,
            'food_type'  => $request->food_type,
            'active'     => $request->active,
        ]);

        return redirect()
            ->route('meals.index', $hotelId)
            ->with('success', 'Meal updated successfully.');
    }


    public function destroy($hotel, Meal $meal)
    {
        $meal->delete();

        return redirect()->route('hotel.meals.index', $hotel)
            ->with('success', 'Meal deleted successfully!');
    }
    public function customersIndex($hotel){
        $customers = User::getCustomers($hotel)->get();
        return view('hotel.customers.index', compact('customers'));

    }
    public function customerCreate()
    {
        $hotel = Auth::user(); // define hotel
        $meals = $hotel->meals;
        $customers = User::Userrole('customer')->get();

        return view('hotel.customers.create', compact('meals','customers'));
    }
    public function customerStore(Request $request,){
        $customers = User::findOrFail($request->customer_id);
        $hotel = Auth::user();
         $customers->update([
            'meal_id'=>$request->meal_id,
            'hotel_id'=>$hotel->id,
         ]);
            //  dd($request->all());customer_id
        return redirect()
        ->route('customer.index', $hotel->id)
        ->with('success', 'Customer created successfully!');
    }
    public function customerDestroy( $customer){
        $hotel = Auth::user(); // define hotel
        $customers = User::findOrFail($customer);

         $customers->update([
            'meal_id'=>null,
            'hotel_id'=>null,
         ]);
         return redirect()
        ->route('customer.index', $hotel->id)
        ->with('success', 'Customer deleted successfully!');
    }

}
