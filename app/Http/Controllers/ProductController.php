<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
// use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $product = Product::all();

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    } //view all products

    public function show(Product $product) {
        // $product = Product::find($id);

        // if (!$product) {
        //     return response()->json([
        //         'success'=>false,
        //         'message'=>'Product not found'
        //     ]);
        // }

        return response()->json([
            'success'=>true,
            'data'=>$product
        ]);
    } //view products by their id


    public function store(StoreProductRequest $request)
    {
        try {
            $data = $request->validated();

            $product = Product::create($data);

            return response()->json([
                'success' => true,
                'message'=>'Product created successfully',
                'data' => $product
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    } //create new product

    public function update(UpdateProductRequest $request, $id)
    {
        try {
            $product = Product::find($id);
            if (!$product) {
                return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }

            $product->update($request->validated());

            return response()->json([
                'success' => true,
                'message'=>'Product updated successfully',
                'data' => $product
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success'=>false,
                'error'=>$e->getMessage()
            ]);
        }
    } //update each product details


    public function delete($id)
    {
        try {
            $product = Product::find($id);
            if (!$product) {
                return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }

            $product->delete();

            return response()->json([
                'success' => true,
                'message'=>'Product deleted successfully',

            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success'=>false,
                'error'=>$e->getMessage()
            ]);
        }
    }

}
