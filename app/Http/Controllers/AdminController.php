<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // admin login index
    public function adminloginindex(){
return view('adminlogin');
    }
    // admin login

    public function adminlogin(Request $request){
        $credentials = $request->only('email', 'password');

        if(Auth::guard('admin')->attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended(route('admin.admindashboard'));
        } else {
            return view('adminlogin')->with('error','Invalid credentials');
        }
    }

    // admin dashboard
public function admindashboard(){
    return view('admin.admindashboard');
}

public function adminlogout(){
    Auth::guard('admin')->logout();
    return redirect()->route('/')->with('msg','Admin Logged Out Successfully');
}




}
