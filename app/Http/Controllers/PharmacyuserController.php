<?php

namespace App\Http\Controllers;

use App\Http\Middleware\pharmacyuser;
use App\Models\medbrands;
use App\Models\medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PharmacyuserController extends Controller
{
    public function pharmacyuserloginpage(){
        return view('pharmacyuser.login');
    }
    public function pharmacyuserlogin(Request $recieve){
    
        $credentials = $recieve->only('email','password');


    if(Auth::guard('pharmacyuser')->attempt($credentials)){
return redirect()->route('pharmacyuserdashboard');
    }
    else {
        return view('pharmacyuser.login')->with('error','Invalid credentials');
    }

    
    }
    public function Pharmacyuserdashboard(){
        return view('pharmacyuser.dashboard');
    }
public function addmedbranduserpage(){
    
return view('pharmacyuser.addmedbrand');


}
public function addmedbranduser(Request $recieve){
    $newbrand = new medbrands();
    $validated = $recieve->validate([
'brand' => 'required',
    ]);
    if($validated){
        $newbrand->brand = $recieve->brand;
        if($newbrand->save()){
            return redirect()->route('pharmacyuserdashboard')->with('msg','Brand Added Succesfully');
        }
        else{
            return redirect()->route('pharmacyuserdashboard')->with('error','Error Adding Medicine Brand');
        }
    }
}

public function addmeduserpage(){
    $datas = medbrands::all();
    return view('pharmacyuser.addmedpage',compact('datas'));
}


public function addmeduser(Request $recieve){
$validated = $recieve->validate([
    'brand' => 'required',
    'med_name' =>'required',
    'batch_num' => 'required',
    'med_qty' => 'required',
    'category' => 'required',
    'purchase_price' => 'required',
    'sell_price' => 'required',
    'exp_date' => 'required',
]);

if($validated){
    $newmed = new medicine();
    $newmed->brand = $recieve->brand;
$newmed->med_name = $recieve->med_name;
$newmed->batch_num = $recieve->batch_num;
$newmed->qty = $recieve->med_qty; 
$newmed->category = $recieve->category;
$newmed->purchase_price = $recieve->purchase_price;
$newmed->sell_price = $recieve->sell_price;
$newmed->exp_date = $recieve->exp_date;

if($newmed->save()){
return redirect()->route('pharmacyuserdashboard')->with('msg','Medicine Added Successfully');
}else{
    return redirect()->route('pharmacyuserdashboard')->with('error','Some Error Occured');
}


}


}
public function showallmeduser(){
    $datas = medicine::all();
    return view('pharmacyuser.allmed',compact('datas'));
}
public function pharmacyuserprofile(){

    $datas = Auth::guard('pharmacyuser')->user();
    return view('pharmacyuser.profile',compact('datas'));
}

public function pharmacyuserprofileupdate(Request $recieve)
{
    $data = Auth::guard('pharmacyuser')->user();

    $validated = $recieve->validate([
        'name'        => 'required',
        'email'       => 'required|email',
        'oldpassword' => 'required',
        'password'    => 'required',
        'mobile'      => 'required'
    ]);

    // Check old password first before updating anything
    if (!Hash::check($recieve->oldpassword, $data->password)) {
        return redirect()
            ->route('pharmacyuserdashboard')
            ->with('error', 'Old password is incorrect');
    }

    // If old password is correct, update
    $data->name     = $recieve->name;
    $data->email    = $recieve->email;
    $data->mobile   = $recieve->mobile;
    $data->password = bcrypt($recieve->password);

    if ($data->save()) {
        return redirect()
            ->route('pharmacyuserdashboard')
            ->with('msg', 'Profile Updated Successfully');
    } else {
        return redirect()
            ->route('pharmacyuserdashboard')
            ->with('error', 'Cannot Update Profile');
    }
}
public function userlogout(){
    $user = Auth::guard('pharmacyuser')
    ->logout();
    return redirect()->route('/')->with('msg','User Logged Out Successfully');

}

public function pharmacyusergeninvoice(){
    $datas = medbrands::all();
    
    return view('pharmacyuser.generateinvoice',compact('datas'));
}

}
