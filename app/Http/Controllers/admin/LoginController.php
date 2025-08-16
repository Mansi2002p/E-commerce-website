<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class LoginController extends Controller
{
    //This method will show admin login page/screen
    public function index()
    {
        return view('admin.login');
    }
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->passes()) {
            // Add logic for successful authentication
            if (Auth::guard(name: 'admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
                if (Auth::guard('admin')->user()->role != "admin") {
                    Auth::guard('admin')->logout(); // Logout the authenticated user
                    return redirect()->route('admin.login')->with('error', 'You are not authorized to access this page.');
                }
            } else {
                return redirect()->route('admin.login')->with(['error', 'Eiether email or password is incorrect.']);
            }
        return redirect()->route('admin.dashboard');

        }else {
               return redirect()->route('admin.login')->withInput()->withErrors(provider: $validator);
             }
        

    }

    

    public function edit(Request $request)
    {
        $users = User::find(id: $request->id);
        if (!$users) {
          return redirect()->back()->with('error', 'user not found.');
        }
        return view(view: 'admin.edit', data: compact(var_name: 'users'));
    }


    public function update(Request $request)
    {
        $data = $request->except('file'); // Exclude file from being directly filled
        $users = User::find($request->id);
    
        if (!$users) {
            return redirect()->back()->with('error', 'User not found.');
        }
    
    
    // Update student with new data
     $users->fill($data)->save();

    return redirect('http://127.0.0.1:8000/admin/dashboard')->with('success', 'Student success Update.');
}

    public function delete(Request $request){
        $data = $request->all();
        $users = User::find($request->id);
      if ($users) {
        $users->delete();
        return redirect('http://127.0.0.1:8000/admin/dashboard')->with('success', 'User successfully deleted.');
    }}

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

}
