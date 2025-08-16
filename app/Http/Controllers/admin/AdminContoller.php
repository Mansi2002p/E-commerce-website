<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\customer;

class AdminContoller extends Controller
{
    //

    public function showCustomers()
    {
        $customers = Customer::all(); // Fetch all customers from the database
        return view('admin.customer', compact('customers'));
    }
    public function editCustomer($id)
    {
        $customer = Customer::find($id);
        return view('admin.customeredit', compact('customer'));
    }


    public function updateCustomer(Request $request, $id)
    {
        $customer = Customer::find($id);
        if ($customer) {
            $customer->name = $request->name;
            $customer->email = $request->email;
            $customer->save();

            return redirect()->route('admin.customers')->with('success', 'Customer updated successfully.');
        }
        return redirect()->route('admin.customers')->with('error', 'Customer not found.');
    }


    public function deleteCustomer($id)
    {
        $customer = Customer::find($id);
        if ($customer) {
            $customer->delete();
            return redirect()->route('admin.customers')->with('success', 'Customer deleted successfully.');
        }
        return redirect()->route('admin.customers')->with('error', 'Customer not found.');
    }
}
