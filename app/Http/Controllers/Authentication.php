<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class Authentication extends Controller
{

    public function login(Request $request)
    {
        // $credentials = $request->only('email','password');
        $credentials = $request->validate([
            "email" => "required",
            "password" => "required"
        ]);

        if (
            Auth::guard('web')->attempt(["email" => $credentials["email"], "password" => $credentials["password"]])
        ) {
      
            $request->session()->regenerate();
            return redirect('/')->with("success", "login success!!");
        } elseif (Auth::guard('admin')->attempt(["email" => $credentials["email"], "password" => $credentials["password"]])) {

            $request->session()->regenerate();
            return redirect('/admin/dashboard')->with("success", "login success admin!!");
       
        } else {
            return redirect('/')->with("err", 'check is her error');
        }
    }
    public function register(Request $request)
    {

        $user_info = $request->validate([
            "name" => ['string', 'required'],
            "email" => ['string', 'required', Rule::unique("users", "email")],
            "password" => ['string', 'required']
        ]);

        $user_info['password'] = Hash::make($user_info["password"]);

        $user =  User::create($user_info);

        Auth::login($user);
        return redirect('/')->with("success", "register success!!");
    }
    public function logOut()
    {

        Auth::logout();
        return redirect('/');
    }
}
