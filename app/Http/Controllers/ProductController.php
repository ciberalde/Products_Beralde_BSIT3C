<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function viewProduct(Request $request){
        $productlist = $request->session()->get('products',[]);

        $search = $request->input('search');
        
        if (!empty($search)) {
         $filtered = [];
            foreach ($productlist as $product) {
                if (strpos(strtolower($product['name']), strtolower($search)) !== false) {
                    $filtered[] = $product;
                }
            }
            $productlist = $filtered;
        }

        return view('ProductInfo', compact('productlist'));
    }

    public function addProduct(Request $request){
        $request->validate([
            'productID'=>'required',
            'name'=>'required',
            'category'=>'required',
            'quantity'=>'required',
            'price'=>'required'
        ]);
        $productlist = $request->session()->get('products', []);

        $productlist[]=[
            'productID'=>$request->productID,
            'name'=>$request->name,
            'category'=>$request->category,
            'quantity'=>$request->quantity,
            'price'=>$request->price,
        ];

        $request->session()->put('products', $productlist);

        return redirect()->route('product.list');
    }

    public function editProduct(Request $request, $index) {
        $productlist = $request->session()->get('products', []);
        
        if (!isset($productlist[$index])) {
            return redirect()->route('product.list')->with('error', 'Product not found.');
        }
        $product = $productlist[$index];
        return view('ProductInfoEdit', compact('product', 'index'));
    }

    public function updateProduct(Request $request, $index) {
        $request->validate([
            'productID'=>'required',
            'name'=>'required',
            'category'=>'required',
            'quantity'=>'required',
            'price'=>'required'
        ]);
        
        $productlist = $request->session()->get('products', []);
        
        if (isset($productlist[$index])) {
            $productlist[$index] = [
                'productID'=>$request->productID,
                'name'=>$request->name,
                'category'=>$request->category,
                'quantity'=>$request->quantity,
                'price'=>$request->price,
            ];
            $request->session()->put('products', $productlist);
        }

        return redirect()->route('product.list')->with('success', 'Product updated successfully.');
    }

    public function deleteproduct(Request $request, $index) {
        $productlist = $request->session()->get('products', []);
        
        if (isset($productlist[$index])) {
            unset($productlist[$index]);
            $request->session()->put('products', array_values($productlist)); // reindex array
        }

        return redirect()->route('product.list')->with('success', 'Product deleted successfully.');
    }
}
