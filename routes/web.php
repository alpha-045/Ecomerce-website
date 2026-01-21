<?php

use App\Http\Controllers\Authentication;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.structuresite.Landingpage');
});

Route::post('/register',[Authentication::class,"register"]);
Route::post('/login',[Authentication::class,"login"]);
Route::post('/logOut',[Authentication::class,"logOut"]);




Route::get('/admin/dashboard',function(){
    return view("pages.Admin.Dash");
 });
//->middleware("auth:admin");


