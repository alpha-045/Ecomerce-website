<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ManageClients extends Controller
{
    public function show(User $client){
        return view("pages.Admin.Users.show")
        ->with("client",$client);
    }

    public function delete(User $client){
        $client->delete();
        return back();

    }

    public function search(Request $request){
        $user =User::whereEmail($request->email)->first();
        
        // return view("pages.Admin.Users.show")
        // ->with("client",$client);
    }
     public function index(){
        $clients = User::all();
        return view("pages.Admin.Users.all")
        ->with("clients",$clients);
    }
    
}
