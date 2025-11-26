<?php

namespace App\Http\Controllers\Front;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;
use Carbon\Carbon;
use App\Models\UserMeals;
use App\Models\User;
use PhpParser\Node\Expr\Cast\Double;

class InvoiceController extends Controller
{
    //
    public function index(Request $request)
    {
        $invoices = $request->user()->invoices()->latest()->paginate(10);
        return view('front.invoices.index', compact('invoices'));
    }



    public function generateInvoice($start,$end)
    {
        $customerMeals=Auth::user()->customerMeals;
        // dd($customerMeals);
        $UserMeals = UserMeals::userMeal(auth()->id())
            ->get()
            ->groupBy('meal_date');

            $start  = Carbon::parse($start)->startOfDay();
            $end    = Carbon::parse($end)->endOfDay();
            $today  = Carbon::now()->format('Y-m-d');

            $datas = [];

            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {

                $dateKey = $date->format('Y-m-d');

                if ($dateKey <= $today) {

                    if (isset($UserMeals[$dateKey])) {

                        $meal = $UserMeals[$dateKey][0];
                        if($meal->day_off){
                            $datas[$dateKey]['day_meal_name']=optional($meal->dayMeal)->name ?? 'general';
                            $datas[$dateKey]['day_meal_prise']=(Double)optional($meal->dayMeal)->price_per_meal ?? 0;
                            $datas[$dateKey]['day_off']=$meal->day_off;
                        }else{
                            $datas[$dateKey]['day_meal_name']='OFF';
                            $datas[$dateKey]['day_meal_prise']= 0;
                            $datas[$dateKey]['day_off']=$meal->day_off;
                        }
                        if($meal->night_off){
                            $datas[$dateKey]['night_meal_name']=optional($meal->nightMeal)->name ?? 'general';
                            $datas[$dateKey]['night_meal_prise']=(Double)optional($meal->dayMeal)->price_per_meal ?? 0;
                            $datas[$dateKey]['night_off']=$meal->night_off;
                        }else{
                            $datas[$dateKey]['night_meal_name']='OFF';
                            $datas[$dateKey]['night_meal_prise']= 0;
                            $datas[$dateKey]['night_off']=$meal->night_off;
                        }


                    }else{
                        $datas[$dateKey]['day_meal_name']=optional($customerMeals)->name;
                        $datas[$dateKey]['day_meal_prise']=(Double)optional($customerMeals)->price_per_meal ?? 0;
                        $datas[$dateKey]['day_off']=0;
                        $datas[$dateKey]['night_meal_name']=optional($customerMeals)->name;
                        $datas[$dateKey]['night_meal_prise']= (Double)optional($customerMeals)->price_per_meal ?? 0;
                        $datas[$dateKey]['night_off']=0;
                    }
                }
            }
            $hotel = null;
            if (Auth::check() && Auth::user()->hotel_id) {
                $hotel = User::with('meals')
                    ->find(Auth::user()->hotel_id);
            }
        // dd($datas);
        // Fetch invoice data (example)
        // $invoice = Invoice::with('user')->findOrFail($id);

        // Pass data to view and load it into PDF
        // $pdf = PDF::loadView('invoices.invoice-template', compact('invoice'));
        $pdf = PDF::loadView('customer.invoice-template',['datas'=>$datas,'hotel'=>$hotel]);

        // Download as PDF
        return $pdf->download("invoice_" . Auth::user()->name . ".pdf");

    }


}
