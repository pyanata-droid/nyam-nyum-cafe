<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required',
            'name'=>'required|max:100',
            'description'=>'nullable',
            'price'=>'required|numeric',
            'stock'=>'required|numeric',
            'image'=>'nullable|image'
        ]);

        $image = null;

        if($request->hasFile('image')){
            $image = $request->file('image')->store('products','public');
        }

        Product::create([
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'stock'=>$request->stock,
            'image'=>$image
        ]);

        return redirect()->route('products.index')
                ->with('success','Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit',compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'=>'required',
            'name'=>'required|max:100',
            'description'=>'nullable',
            'price'=>'required|numeric',
            'stock'=>'required|numeric',
            'image'=>'nullable|image'
        ]);

        if($request->hasFile('image')){
            $product->image = $request->file('image')->store('products','public');
        }

        $product->category_id=$request->category_id;
        $product->name=$request->name;
        $product->description=$request->description;
        $product->price=$request->price;
        $product->stock=$request->stock;

        $product->save();

        return redirect()->route('products.index')
                ->with('success','Produk berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success','Produk berhasil dihapus.');
    }
}