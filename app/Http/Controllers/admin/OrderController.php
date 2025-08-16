<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    //
    // public function adminOrders()
    // {
    //     // Fetch all orders with associated items and products
    //     $orders = Order::with('orderItems.product')->get();
    //     return view('admin.order', compact('orders'));
    // }

    // public function adminOrderDetails($orderId)
    // {
    //     // Fetch the specific order with its items and products
    //     $order = Order::with('orderItems.product')->findOrFail($orderId);
    //     return view('admin.orderdetails', compact('order'));
    // }





    public function adminOrders()
    {
        // Fetch all orders with associated items and products
        $orders = Order::with('orderItems.product')->get();
        return view('admin.order', compact('orders'));
    }

    public function adminOrderDetails($orderId)
    {
        // Fetch the specific order with its items and products
        $order = Order::with('orderItems.product')->findOrFail($orderId);
        // dd($order);
        return view('admin.orderdetails', compact('order'));
    }

    public function updateStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,canceled',
        ]);
    
        $order = Order::findOrFail($orderId);
        $order->status = $request->status; // Assign validated status
        $order->updated_at = now(); // Set current timestamp
        $order->save(); // Save changes to the database
        // dd($request->status);
        return redirect()->route('admin.orders')->with('success', 'Order status updated successfully!');
    }
    
    
}


