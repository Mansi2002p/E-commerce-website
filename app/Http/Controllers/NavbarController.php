<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;


class NavbarController extends Controller
{
    //
    public function showOrderLink()
    {
        // Get the most recent order for the logged-in user
        $order = Order::where('cust_id', Auth::id())->latest()->first();

        // Pass the $order variable to the view
        return view('order.details', compact('order'));
    }
}
