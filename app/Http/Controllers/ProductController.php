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
            'description' => $request->description ?? '',
        ];

        Product::create($data);

        return redirect('/products');
    }

    public function show($id)
    {
        $products = Product::find($id);

        return view('products.show', ['SingleProduct' => $products]);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();

        return redirect('/products');
    }

    public function edit($id)
    {
        $products = Product::find($id);

        return view('products.edit', ['SingleProduct' => $products]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $updata = [
            'name' => $request->name,
            'quantity' => $request->quantity,
            'description' => $request->description ?? '',
        ];
        $product->update($updata);

        return redirect('/products');
    }
}
