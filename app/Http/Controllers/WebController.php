<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WebController extends Controller
{

    //homepage - Show featured products and categories
    public function home()
    {
        $categories = Category::withCount('products')
            ->limit(4)
            ->get();

        $featuredProducts = Product::with('category')
                            ->limit(6)
                            ->get();

        return view('welcome', [
            'products' => $featuredProducts,
            'categories' => $categories]);
    }

    //all products page
    public function allProducts(Request $request)
    {
        $query = Product::with('category');
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->sort == 'price_low') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sory == 'price_high') {
            $query->orderBy('price', 'desc');
        } elseif ($request->sort == 'name_asc') {
            $query->orderBy('name', 'asc');
        } elseif ($request->sort == 'name_desc') {
            $query->orderBy('name', 'desc');
        }

        $products = $query->get();
        $categories = Category::all();
        return view('all-products', [
            'products'=>$products,
            'categories'=>$categories
        ]);


        $products = Product::with('category')->get();
        return view('all-products', ['products' => $products]);

    }

    //all categories page
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('categories', ['categories'=>$categories]);
    }

    //products by category
    public function categoryProducts($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)
                            ->with('category')
                            ->get();
        return view('category-products', [
            'category'=>$category,
            'products'=>$products
        ]);
    }

    //product details
    public function productDetails($id)
     {
        $product = Product::with('category')->findOrFail($id);
        return view('product-details', ['product'=> $product]);
    }

    //add product to cart
    public function addtoCart($id)
    {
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
    }

    //view cart
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        return view('cart', ['cart' => $cart]);
    }

    //remove product in cart
    public function removefromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    //show checkout page
    public function showCheckout()
    {
        $cart = session()->get('cart', []);

        if (count($cart) == 0) {
            return redirect('/cart');
        }

        return view('checkout', ['cart'=>$cart]);
    }

    //process checkout
    public function processCheckout(Request $request)
    {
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
                'email'=> $request->email,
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
    }

    //order confirmation page
    public function orderConfirmation($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);
        return view('order-confirmation',['order'=>$order]);
    }

    //dashboard for authenticated users
    public function dashboard()
    {
        return view('dashboard');
    }

    //order history page
    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
        ->latest()
        ->get();

        return view('my-orders', compact('orders'));
    }

    //order details page
    public function orderDetails($id) {
        $order = Order::with('orderItems.product')
        ->where('id',$id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

        return view('order-details', compact('order'));
    }

}
