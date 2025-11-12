<?php

// app/Http/Controllers/ProductController.php
namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function fetchProducts()
    {
        $products = Products::all();
        return response()->json(['products' => $products]);
    }

    public function store(Request $request)
    {
        $product = Products::create($request->all());
        return response()->json(['success' => true, 'product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $product = Products::find($id);
        $product->update($request->all());
        return response()->json(['success' => true, 'product' => $product]);
    }

    public function destroy($id)
    {
        Products::destroy($id);
        return response()->json(['success' => true]);
    }
}
