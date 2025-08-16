<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\Cart;


class OrderController extends Controller
{
    //


    public function confirmation($orderId)
    {
        $order = Order::with('orderItems')->findOrFail($orderId);
        // dd($order);
        $custId = Auth::id();

        // Clear the cart for the customer
        Cart::where('cust_id', $custId)->delete();
        return view('orderconfirmation', compact('order'));
    }


    public function Orders()
    {
        // Fetch all orders with associated items and products
        $orders = Order::with('orderItems.product')->get();
        // dd($orders);
        return view('orderdetail', compact('orders'));
    }

    public function showOrders()
    {
        $orders = Order::with(['orderItems.product'])->where('cust_id', Auth::id())->get();
        return view('orderdetails', compact('orders'));
    }

    public function trackOrder($orderId)
    {
        // Fetch the order by ID for the logged-in user
        $order = Order::with('orderItems.product')->where('order_id', $orderId)->where('cust_id', Auth::id())->firstOrFail();

        // Return the view with the order details
        return view('trackorder', compact('order'));
    }
    public function __construct()
    {
        // Share the most recent order across all views
        view()->share('order', $this->getLatestOrder());
    }
    private function getLatestOrder()
    {
        // Get the most recent order for the logged-in user
        return Order::where('cust_id', Auth::id())->latest()->first();
    }
}
