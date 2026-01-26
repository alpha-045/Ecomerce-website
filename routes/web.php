<?php

use App\Http\Controllers\Authentication;
use App\Http\Controllers\ManageCategory;
use App\Http\Controllers\ManageClients;
use App\Http\Controllers\Manageproduct;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.structuresite.Landingpage');
});

Route::post('/register',[Authentication::class,"register"]);
Route::post('/login',[Authentication::class,"login"]);
Route::post('/logOut',[Authentication::class,"logOut"]);




Route::get('/admin/dashboard',function(){
    return view("pages.Admin.Users.all");
 })->middleware("auth:admin");

//users
Route::get("/Users",[ManageClients::class,"index"]);
Route::get("/User/show/{client}",[ManageClients::class,"show"]);
Route::delete("/User/delete/{client}",[ManageClients::class,"delete"]);
Route::get("/User/search",[ManageClients::class,"search"]);
//categories
Route::get("/Categories",[ManageCategory::class,"index"])->name('category.index');
Route::post("/category/add",[ManageCategory::class,"store"]);
Route::delete("/Category/delete/{cat}",[ManageCategory::class,"delete"]);
Route::put("/Category/update",[ManageCategory::class,"search"]);

//products
Route::resource("/Products",Manageproduct::class);

