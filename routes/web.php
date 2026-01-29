<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;

Route::get('/', function () {
    $categories = Category::withCount('products')->get();
    $featuredProducts = Product::with('category')
                        ->latest()
                        ->limit(6)
                        ->get();

    // $products = Product::with('category')->get();
    return view('welcome', ['products' => $featuredProducts, 'categories' => $categories]);
});

Route::get('/all-products', function() {
    $products = Product::with('category')->get();
    return view('all-products', ['products' => $products]);
});


Route::get('/categories', function () {
    $categories = Category::withCount('products')->get();
    return view('categories', ['categories'=>$categories]);
});


Route::get('/categories/{slug}', function ($slug) {
    $category = Category::where('slug', $slug)->firstOrFail();
    $products = Product::where('category_id', $category->id)
                        ->with('category')
                        ->get();
    return view('category-products', [
        'category'=>$category,
        'products'=>$products
    ]);
});

Route::get('/products/{id}', function ($id) {
    $product = Product::with('category')->findOrFail($id);
    return view('product-details', ['product'=> $product]);
});


Route::get('/cart/add/{id}', function ($id) {
    $product = Product::findOrFail($id);

    if ($product->stock <= 0) {
        return redirect()->back()->with('error', 'Sorry, this product is out of stock.');
    }

    $cart = session()->get('cart', []);

    $currentQuantity = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
    if ($currentQuantity >= $product->stock) {
        return redirect()->back()->with('error', 'Cannot add more. Only ' . $product->stock . ' units available.');
    }

    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            'name' => $product->name,
            'price'=> $product->price,
            'quantity'=> 1
        ];
    }

    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Product added to cart!');
});


Route::get('/cart', function() {
    $cart = session()->get('cart', []);
    return view('cart', ['cart' => $cart]);
});


Route::get('/cart/remove/{id}', function ($id) {
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        unset($cart[$id]);
    }

    session()->put('cart', $cart);

    return redirect('/cart');
});


Route::get('/checkout', function() {
    $cart = session()->get('cart', []);

    if (count($cart) == 0) {
        return redirect('/cart');
    }

    return view('checkout', ['cart'=>$cart]);
});


Route::get('/order-confirmation/{id}', function ($id) {
    $order = Order::with('orderItems.product')->findOrFail($id);
    return view('order-confirmation',['order'=>$order]);
});


Route::post('/checkout', function(Illuminate\Http\Request $request) {
    $cart = session()->get('cart', []);

    if (count($cart) == 0) {
        return redirect('/cart');
    }

    DB::beginTransaction();

    try {
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping_fee = $request->shipping_fee ?? 0;
        $discount_amount = $request->discount_amount ?? 0;
        $total = $subtotal + $shipping_fee - $discount_amount;

        $order_number = 'ORDER-' . Str::upper(Str::random(5));

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => $order_number,
            'customer_name' => $request->customer_name,
            'phone_number' => $request->phone_number,
            'shipping_address' => $request->shipping_address,
            'shipping_fee' => $shipping_fee,
            'discount_amount' => $discount_amount,
            'total' => $total
        ]);

        foreach ($cart as $product_id => $item) {
            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$product_id,
                'quantity'=>$item['quantity'],
                'price'=>$item['price'],
                'subtotal'=>$item['price'] * $item['quantity']
            ]);

            $product = Product::find($product_id);
            if ($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }
        DB::commit();

        session()->forget('cart');
        return redirect('/order-confirmation/' . $order->id);

    } catch (\Exception $e) {
    DB::rollBack();
    return redirect('/checkout')->with('error', 'Order failed. Please try again.');
    }
});


// authentication routes
require __DIR__.'/auth.php';


// dashboard (protected route)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function() {
        return view('dashboard');
    })->name('dashboard');
});

