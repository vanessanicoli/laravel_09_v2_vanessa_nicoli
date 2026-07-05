<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
        
    public function addProduct(){
        return view('product.addProduct');
    }

    public function submit(ProductRequest $request){
        // dd($request->all());

        // $product = new Product();

        // $product->name = $request->name;
        // $product->price = $request->price;
        // $product->description = $request->description;

        // $product->save();

        $name = $request->name;
        $price = $request->price;
        $description = $request->description;

        $img = null;

        if( $request->file('img') ){
            $img = $request->file('img')->store('img', 'public');
        }

        Product::create([
            'name' => $name,
            'price' => $price,
            'description' => $description,
            'img' => $img
        ]);

        return redirect(route('thankYou'));
    }

    public function showProducts(){
        $products = Product::all();

        return view('product.showProducts', ['products'=>$products]);
    }
}
