<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class Manageproduct extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with("CategoryName")->get();
   

        return  view("pages.Admin.product.all")
            ->with("products", $products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cat = Category::all();
        return view("pages.Admin.product.create", compact("cat"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'status' => 'required|in:active,inactive',
            'category_id' => 'nullable|exists:categories,id',
            'image_url' => 'nullable|image|mimes:jpg,png,jpeg'
        ]);

        if ($request->hasFile('image_url')) {
            $data['image_url'] = $request->file('image_url')->store('products', 'public');
        }
        Product::create($data);
        return redirect()->route('Products.index')->with('success', 'Product added successfully');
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
        $product = Product::find($id);
        $cat = Category::all();
        return view("pages.Admin.product.update",compact(["product","cat"]));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
    {
        // جلب المنتج
        $product = Product::findOrFail($id);

        // Validate البيانات
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'status' => 'required|in:active,inactive',
            'category_id' => 'nullable|exists:categories,id',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);
        if ($request->hasFile('image_url')) {
   
            Storage::disk('public')->delete($product->image_url);

   
            $data['image_url'] = $request->file('image_url')->store('products', 'public');
        }

   
        $product->update($data);

      
        return redirect()->route('Products.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $product = Product::findOrFail($id);

    // حذف الصورة إذا موجودة
    if ($product->image_url && File::exists(public_path('products/' . $product->image_url))) {
        File::delete(public_path('products/' . $product->image_url));
    }

    $product->delete();

    return redirect()->route('Products.index')->with('success', 'Product deleted successfully!');


    }
}
