<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    //
    public function index(){
        return view("admin.dashboard");
    }
    public function usersList() {
        $users = User::get();
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.dashboard', data: ['userslist' => $users]);
    }
}
