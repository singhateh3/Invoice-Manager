<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
     public function dashboard()
    {
        $userCount  = User::count();
        $invoiceCount = Invoice::count();
        $authUserinvoices = Auth::user()->invoices;
        return response()->json(['user_count'=> $userCount, 'invoice_count'=> $invoiceCount, 'auth_user_invoices'=> $authUserinvoices]);
    }
}
