<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;


class PaymentController extends Controller
{
    //
    public function create($orderId)
    {
        $order = Order::findOrFail($orderId);
        // dd($orderId);
        // Fetch the order details
        $cart = $order->cartItems;
        return view('payments', compact('order', 'cart')); // Return the payment form view
    }

 
    public function store(Request $request)
{
    // dd($request->all());
    // Validate the payment form data
    $validated = $request->validate([
        'order_id' => 'required|exists:orders,order_id',
        'name' => 'required|string',
        'amount' => 'required|numeric',
        'payment_method' => 'required|string',
        'transaction_id' => 'required',
    ]);

    // Save the payment in the database
    $payment = Payment::create([
        'order_id' => $request->order_id,
        'transition_id' => $request->transaction_id,
        'status' => 'completed', // Mark the payment as active
    ]);

    $order = Order::where('order_id',$request->order_id)->first();
    return view('paymentconfirmation', compact('order','payment'));

}

public function confirmationpayments($orderId)
{
    $order = Order::findOrFail($orderId);   
    // $payment = Payment::findOrFail($paymentId);
    return view('paymentconfirmation', compact('order'));
}

}
