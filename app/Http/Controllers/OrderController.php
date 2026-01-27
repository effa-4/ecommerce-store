<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
// use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems.product')->get();
        //get orders, items, and products
        return response()->json([
            'success'=>true,
            'data'=>$orders
        ]);
    } //view all orders


    public function store(StoreOrderRequest $request)
    {
        DB::beginTransaction();
        //starts tracking changes - if any step fails, all changes are rolled back

        try {
            $subtotal = 0;
            $orderItemsData = [];
            //temporarily stores item info before saving

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                if (!$product) {
                    return response()->json([
                        'success'=>false,
                        'message'=>"Product not found"
                    ]);
                }
                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'success'=>false,
                        'message'=>"Insufficient stock"
                    ]);
                }
                //ensure product exists

                $price = $product->price;
                $itemSubtotal = $price * $item['quantity'];
                $subtotal += $itemSubtotal;
                //calculate item subtotal

                $orderItemsData[] = [
                    'product'=>$product,
                    'quantity'=>$item['quantity'],
                    'price'=>$price,
                    'subtotal'=>$itemSubtotal
                ];
                //create order first then create items
            }

            $shipping_fee = $request->shipping_fee ?? 0; //use shipping_fee if provided, otherwise use 0
            $discount_amount = $request->discount_amount ?? 0;
            $total = $subtotal + $shipping_fee = $discount_amount;
            //calculate final total

            $order_number = 'ORDER-' . Str::upper(Str::random(5));
            //generates unique order number

            $order = Order::create([
                'order_number'=>$order_number,
                'customer_name'=>$request->customer_name,
                'shipping_fee'=>$shipping_fee,
                'discount_amount'=> $discount_amount,
                'total'=> $total,
                'shipping_address'=>$request->shipping_address,
                'phone_number'=> $request->phone_number
            ]);
            //create order - inserts new row into 'orders' table

            foreach ($orderItemsData as $itemData) {
                OrderItem::create([
                    'order_id'=>$order->id,
                    'product_id'=>$itemData['product']->id,
                    'quantity' => $itemData['quantity'],
                    'price'=> $itemData['price'],
                    'subtotal'=>$itemData['subtotal']
                ]);

                $itemData['product']->decrement('stock', $itemData['quantity']);
            }
            //for each item, create order item and reduce product stock

            DB::commit();
            //saves all changes permanently

            return response()->json([
                'success'=>true,
                'message'=>'Order created successfully',
                'data'=>$order->load('orderItems.product')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            //undo all changes

            return response()->json([
                'success'=>false,
                'message'=>'Order creation failed',
                'error'=>$e->getMessage()
            ]);
        }

    }


    public function show($id) {
        $order = Order::with('orderItems.product')->find($id);
            if (!$order) {
                return response()->json([
                    'success'=>false,
                    'message'=>'Order not found'
                ]);
            }

            return response() ->json([
                'success'=>true,
                'data'=>$order
            ]);
    } //display each order


    public function update(UpdateOrderRequest $request, $id)
    {
        try {
            $order = Order::find($id);
            if (!$order) {
                return response()->json([
                    'success'=>false,
                    'message'=> 'Order not found'
                ]);
            }

            //get validated data
            $validated = $request->validated();

            // Recalculate total if fees changed
            if (isset($validated['shipping_fee']) || isset($validated['discount_amount'])) {
                //check if shipping_fee OR discount_amount exists
                $itemsTotal = $order->orderItems->sum('subtotal');
                $shipping_fee = $validated['shipping_fee'] ?? $order->shipping_fee;
                //use shipping fee if provided, else keep existing fee 0
                $discount_amount = $validated['discount_amount'] ?? $order->discount_amount;
                //use dicount if provided, else keep existing amt 0
                $validated['total'] = $itemsTotal + $shipping_fee - $discount_amount;
            }

            $order->update($validated);

            return response()->json([
                'success'=>true,
                'message'=>'Order updated successfully',
                'data'=>$order->load('orderItems.product')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success'=>false,
                'error'=>$e->getMessage()
            ]);
        }
        } // update each order details


    public function destroy($id)
    {
        DB::beginTransaction();
        //starts tracking changes - if any step fails, all changes are undone
        try {
            $order = Order::with('orderItems.product')->find($id);
            //get one specific order by id with order items and its product
            if (!$order) {
                return response()->json([
                    'success'=>false,
                    'message'=>'Order not found'
                ]);
            }

            foreach ($order->orderItems as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
                //loop every item in the order and check if products exist - increase product stock by quantity ordered
            }

            $order->delete();

            DB::commit();
            //stock restored and order deleted permanently

            return response()->json([
                'success'=>true,
                'message'=>'Order deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success'=>false,
                'error'=>$e->getMessage()
            ]);
        }
    }
}
