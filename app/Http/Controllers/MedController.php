<?php

namespace App\Http\Controllers;

use App\Models\medbrands;
use App\Models\medicine;
use Illuminate\Http\Request;

class MedController extends Controller
{


public function addbrandpage(){
return view('admin.addmedbrand');

}



    public function addbrand(Request $recieve){
$validbrand = $recieve->validate([
    'brand'=>'required'
]);
if($validbrand){
    $newbrand = new medbrands();
    $newbrand->brand = $recieve->brand;
    if($newbrand->save()){
        return redirect()->route('admin.admindashboard')->with('msg','Brand Added Successfully');
    }
}
else{
    redirect()->route('admin.admindashboard')->with('error','There Is No Valid Brand Name Provided');
}
    }


public function addmedpage(){
    $datas = medbrands::all();
return view('admin.addmedicine',compact('datas'));
}

public function addmed(Request $recieve ){
    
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
return redirect()->route('admin.admindashboard')->with('msg','Medicine Added Successfully');
}else{
    return redirect()->route('admin.admindashboard')->with('error','Some Error Occured');
}


}



}



public function allmedshow(){
    $datas = medicine::all();
    return view('admin.allmed',compact('datas'));
}

public function editmed($id){
    $brands = medbrands::all();
$data = medicine::find($id);
if($data){
return view('admin.editmed',['data'=>$data,'brands'=>$brands]);
}else{
    return redirect()->route('showallmed')->with('error','no data find');
}

}
public function updatemed(Request $recieve,$id){
    $newmed = medicine::find($id);
if($newmed){

    $newmed->brand = $recieve->brand;
    $newmed->med_name = $recieve->med_name;
    $newmed->batch_num = $recieve->batch_num;
    $newmed->qty = $recieve->med_qty; 
    $newmed->category = $recieve->category;
    $newmed->purchase_price = $recieve->purchase_price;
    $newmed->sell_price = $recieve->sell_price;
    $newmed->exp_date = $recieve->exp_date;
if($newmed->save()){
    return redirect()->route('showallmed')->with('msg','details updated successfully');
}
else{
    return redirect()->route('showallmed')->with('error','no data find');
}
}}

public function delmed($id){
    $data = medicine::find($id);
if($data){
    $data::destroy($id);
}

}





}
