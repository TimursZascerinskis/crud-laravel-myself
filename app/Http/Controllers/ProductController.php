<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', ['products' => $products]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = [
            'name' => $request->name,
            'quantity' => $request->quantity,
            'description' => $request->description,
        ];
        $product = Product::create($data);

        return redirect('/products'.$product->id.'/show');
    }

    public function show($id)
    {
        $product = Product::find($id);

        return view('products.show', ['SingleProduct' => $products]);
    }
}
