<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class ManageCategory extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_category = Category::all();

        return view("pages.Admin.category.all",compact("all_category"));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $name =  $request->validate(["name"=>"string|required"]);

        Category::create($name);
        return redirect()->route("category.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $id)
    {
        $cat = Category::find($id);
        $cat->delete();
           return redirect()->route("category.index");
    }
}
