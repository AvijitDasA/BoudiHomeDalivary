<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Models\Invoice;

class InvoiceController extends Controller
{
    //

    public function index()
    {
        $invoices = Invoice::with('user')->latest()->paginate(20);
        return view('admin.invoices.index', compact('invoices'));
    }
}
