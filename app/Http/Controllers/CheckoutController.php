<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller

{
    public function index()
    {
        $custId = Auth::id();
        $cart = Cart::with('product')->get();
        $cart = Cart::with('product')->where('cust_id', $custId)->get();
         // Using Eloquent to fetch cart items and their associated products
         if ($cart->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty!');
        }
        return view('checkout', compact('cart'));
    }


    public function process(Request $request)
    {
        // Validate the incoming order data
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'payment_method' => 'required|string',
        ]);

       
    
        // Fetch the cart items with associated products
        $cart = Cart::with('product')->get();
    
        // Calculate the total amount
        $totalAmount = $cart->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
    
        // Get the authenticated user's ID (cust_id)
        $custId = Auth::id();
        // dd($custId);
        // This assumes that the user is logged in and Auth::id() returns the logged-in user's ID
    
       
        if (!$custId) {
            
            return redirect()->route('login')->with('error', 'You must be logged in to place an order');
        }
    
        // Create the order and associate it with the customer (cust_id)
        $order = Order::create([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'total_amount' => $totalAmount,
              'cust_id' => $custId,
           // Make sure cust_id is passed here
        ]);
    
        // Create the order items and associate them with the order
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->order_id, // Use the correct primary key field from the orders table
                'prod_id' => $item->prod_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
                'cust_id' => $custId, // Ensure the cust_id is also passed to the order items

                // dd($cart->cust_id),
            ]);
        }
    
        // Clear the cart session after placing the order
        Cart::where('cust_id', $custId)->delete();

    
        // Redirect to the order confirmation page
        return redirect()->route('order.confirmation', ['order' => $order->order_id])
            ->with('success', 'Your order has been placed successfully!');
    }
    
}
