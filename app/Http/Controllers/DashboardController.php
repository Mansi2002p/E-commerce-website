<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    // mwthos will show dashboard page for customer
    public function index(){
        return view("dashboard");
    }

    public function userList()
    {
        $users = User::get(); // Fetch all users
        // dd($users);
        $users = User::where('role', '!=', 'admin')->get();
        return view('dashboard', ['userslist' => $users]); // Pass it as 'userslist'
    }
}
