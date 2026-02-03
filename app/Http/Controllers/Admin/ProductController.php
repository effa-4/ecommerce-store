<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query=Product::with('category');

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('id','asc')->paginate(10);
        // $products=Product::with('category')->oldest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories=Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $validated= $request->validated();

        $product = Product::create($validated);

        if ($request->hasFile('image')) {
            $product->addMedia($request->file('image'))
                    ->toMediaCollection('product-images');
        }

        return redirect()->route('admin.products.index')
                        ->with('success', 'Product created successfully');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        $product->update($validated);

        if ($request->hasFile('image')) {
            $product->clearMediaCollection('product-images');
            $product->addMedia($request->file('image'))
                   ->toMediaCollection('product-images');
        }

        return redirect()->route('admin.products.index')
                        ->with('success', 'Product updated successfully!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function destroy(Product $product)
    {
        $product->clearMediaCollection('product-images');
        $product->delete();
        return redirect()->route('admin.products.index')
                        ->with('success', 'Product deleted successfully');
    }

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
