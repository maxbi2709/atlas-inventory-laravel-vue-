<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
   public function index()
   {
    $products = Product::oldest()->get();
       return inertia('products/Index', compact('products'));
   }

   public function create()
   {
       return inertia('products/Create', []);
   }

   public function store(Request $request)
   {
       $data = $request->validate([
           'name' => 'required|string|max:255',
           'price' => 'required|numeric',
           'description' => 'required ',
       ]);

       Product::create($data);
       return redirect()->route('products.index')->with('message', 'Product created successfully.');
   }

   public function edit(Product $product)
   {
       return inertia('products/Edit', compact('product'));

   }

   public function update(Request $request, Product $product)
   {
       $data = $request->validate([
           'name' => 'required|string|max:255',
           'price' => 'required|numeric',
           'description' => 'required ',
       ]);

       $product->update($data);
       return redirect()->route('products.index')->with('message', 'Product updated successfully.');
   }

   public function destroy(Product $product)
   {
       $product->delete();
       return redirect()->route('products.index')->with('message', 'Product deleted successfully.');
   }
}
