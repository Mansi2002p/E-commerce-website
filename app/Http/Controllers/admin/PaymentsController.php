<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;


class PaymentsController extends Controller
{

    public function index(Request $request)
    {

        $payments = Payment::all();
        // echo $payments;
        $paymentIds = $payments->select('id');
        //  dd($paymentIds);

        $paymentTransition = $payments->select('transition_id');
        //  dd($paymentTransition);

        // This returns a collection of IDs

        if ($request->has('order_id')) {
            $orders = Order::where('order_id', $request->order_id)->get();
            dd($request->order_id);
        } else {
            $orders = Order::all();
        }

        return view('admin.payments', compact('orders', 'payments'));
    }
    // Update payment status
    public function updateStatus(Request $request)
    {
        $validatedData = $request->validate([
            'paymentId' => 'required|integer|exists:payments,id',
            'status' => 'required|string|in:pending,completed,failed',
        ]);

        $payment = Payment::find($validatedData['paymentId']);
        $payment->status = $validatedData['status'];

        if ($payment->save()) {
            return response()->json(['success' => true, 'message' => 'Payment status updated successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Failed to update payment status.']);
    }







    public function showOrders()
    {


        $orders = Order::with('payment')->get();


        // Use 'payments' for hasMany
        // Eager-load payments
        return view('admin.payments', compact('orders'));
    }
}
