<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $posts = Product::paginate(15);

        dd($posts); //in the next chapter we will send it to the view...
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $price = (float) str_replace(['.', ','], ['', '.'], $data['price']);

        $data['in_stock']    = 48; //it is hardcoded but we will still add it to the form
        $data['price']       = $price * 100;
        $data['is_active']      = true;

        $product = Product::create($data);

        return redirect()->route('products.edit', ['product' => $product->id]);
    }

    public function show($product)
    {
        return redirect()->route('products.edit', ['product' => $product]);
    }

    public function edit($product)
    {
        $product = Product::findOrFail($product);

        $product->price = $product->price / 100;

        return view('products.edit', compact('product'));
    }

    public function update($product, Request $request)
    {
        //Updating with mass assignment
        $data = $request->all();
        $price = (float) str_replace(['.', ','], ['', '.'], $data['price']);
        $data['price'] = $price * 100;

        $product = Product::findOrFail($product);
        $product->update($data);

        return redirect()->route('products.edit', ['product' => $product->id]);
    }

    public function destroy($product)
    {
        $product = Product::findOrFail($product);
        $product->delete();

        return redirect()->route('products.index');
    }
}
