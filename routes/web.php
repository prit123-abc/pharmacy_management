<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedController;
use App\Http\Controllers\PharmacyuserController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminCheck;

Route::get('/', function () {
    return view('welcome');
})->name('/');

Route::get('/adminlogin',[AdminController::class,'adminloginindex']);
Route::post('/adminlogin',[AdminController::class,'adminlogin'])->name('adminlogin');
Route::get('/admindashboard',[AdminController::class,'admindashboard'])->name('admin.admindashboard')->middleware('admincheck');
Route::post('/adminlogout',[AdminController::class,'adminlogout'])->name('adminlogout');


// med brands
Route::get('/addmedbrand',[MedController::class,'addbrandpage'])->name('addmedbrandpage')->middleware('admincheck');
Route::post('/addmedbrand',[MedController::class,'addbrand'])->name('addmedbrand')->middleware('admincheck');
// add med 
Route::get('/addmed',[MedController::class,'addmedpage'])->name('addmedpage')->middleware('admincheck');
Route::post('/addmed',[MedController::class,'addmed'])->name('addmed')->middleware('admincheck');



Route::get('/showallmed',[MedController::class,'allmedshow'])->name('showallmed')->middleware('admincheck');
Route::get('/editmed/{id}',[MedController::class,'editmed'])->name('editmed')->middleware('admincheck');
Route::post('/updatemed/{id}',[MedController::class,'updatemed'])->name('updatemed')->middleware('admincheck');
Route::get('/delmed/{id}',[MedController::class,'delmed'])->name('delmed')->middleware('admincheck');
// Route::post('/showallmed',[MedController::class,'allmedshow'])->name('showallmed')->middleware('admincheck');




Route::get('/pharmacyuserloginpage',[PharmacyuserController::class,'pharmacyuserloginpage'])->name('pharmacyuserloginpage');
Route::post('/pharmacyuserlogin',[PharmacyuserController::class,'pharmacyuserlogin'])->name('pharmacyuserlogin');
Route::get('pharmacyuserdashboard',[PharmacyuserController::class,'Pharmacyuserdashboard'])->name('pharmacyuserdashboard')->middleware('pharmacyuser');

Route::get('addmedbranduser',[PharmacyuserController::class,'addmedbranduserpage'])->name('addmedbranduserpage')->middleware('pharmacyuser');
Route::post('addmedbranduser',[PharmacyuserController::class,'addmedbranduser'])->name('addmedbranduser')->middleware('pharmacyuser');

Route::get('addmeduserpage',[PharmacyuserController::class,'addmeduserpage'])->name('addmeduserpage')->middleware('pharmacyuser');
Route::post('addmeduser',[PharmacyuserController::class,'addmeduser'])->name('addmeduser')->middleware('pharmacyuser');
Route::get('showallmeduser',[PharmacyuserController::class,'showallmeduser'])->name('showallmeduser')->middleware('pharmacyuser');
Route::get('pharmacyuserprofile',[PharmacyuserController::class,'pharmacyuserprofile'])->name('pharmacyuserprofile')->middleware('pharmacyuser');
Route::post('pharmacyuserprofile',[PharmacyuserController::class,'pharmacyuserprofileupdate'])->name('pharmacyuserprofileupdate')->middleware('pharmacyuser');

Route::post('userlogout',[PharmacyuserController::class,'userlogout'])->name('userlogout')->middleware('pharmacyuser');



//
Route::get('pharmacyusergeninvoice',[PharmacyuserController::class,'pharmacyusergeninvoice'])->name('pharmacyusergeninvoice')->middleware('pharmacyuser');
Route::post('generateinvoice',[PharmacyuserController::class,'generateinvoice'])->name('generateinvoice')->middleware('pharmacyuser');


Route::get('allinvoice',[PharmacyuserController::class,'allinvoice'])->name('allinvoice')->middleware('pharmacyuser');