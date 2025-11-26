<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\UserMeals;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if($user->role == "customer"){
            $start = Carbon::now()->startOfMonth();
            $nowday   = Carbon::now()->format('Y-m-d');
            $end   = Carbon::now()->endOfMonth();
            // Get meal records for the month (grouped by date)
            $mealRecords = UserMeals::where('user_id', Auth::id())
                ->whereBetween('meal_date', [$start, $end])
                ->get()->groupBy('meal_date');
                // dd($mealRecords["2025-11-22"]);
            $hotel = null;
            if (Auth::check() && Auth::user()->hotel_id) {
                $hotel = User::with('meals')
                    ->find(Auth::user()->hotel_id);
            }


            $days = [];
            $date = $start->copy();

            while ($date->lte($end)) {
                $day = $date->format('d'); // 01, 02, 03 ...
                $fullday = $date->format('Y-m-d');
                // If no record for that day → OFF day
                if (isset($mealRecords[$fullday])) {
                    // $data=[
                    //     'mealRecords'=> $mealRecords[$day];
                    //     'fullday'=>$fullday
                    // ];
                    // dd($mealRecords[$fullday]);
                    $days[$fullday] = $mealRecords[$fullday][0];
                } else {
                    $days[$fullday] = []; // The meals on this day
                }

                $date->addDay();
            }
            return view('customer.dashboard',['days' => $days,'nowday'=>$nowday,'hotel'=>$hotel,'start'=>$start,'end'=>$end]);
        }
        if($user->role == "hotel"){
            return view('hotel.dashboard');
        }

    }
}
