<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('backend.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats = Category::all();
        return view('backend.products.create', compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request);
        $product = new Product();
        $request->validate([
            'name' => 'required|max:50|min:5',
            'details' => 'required|max:300|min:5',
            'price' => 'required|gt:0',
            'quantity' => 'required|gt:0',
            'photo' => 'image|mimes:jpeg,png,jpg|max:1024',
            'category' => 'required'
        ]);

        if($request->file('photo') ==""){
            $imageName = 'nophoto.jpg';

        }else{

            $imageName = 'PR'. time().'.'.$request->photo->extension();
            
            //Upload Photo
            $request->file('photo')->move(public_path('backend/product_featured_photos'), $imageName);
        }
            
            //Data Insert
             $product-> name = $request->name;
            $product->description = $request->details;
            $product->price = $request->price;
            $product->quantity = $request->quantity;
            $product->quantity_id = $request->category;
            $product->featured_photo = 'backend/product_featured_photos/' . $imageName;

            //dd($request->photo);
            //dd($product);
     
        $product->save();
        return redirect("/products")->with('success', 'New Product Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //dd($product);
        return view('backend.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //dd($product);
        $product->delete();
        return redirect("/products")->with('success','product Successfully Deleted!');
    }
}
