<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //Get all existing orders
        $orders = DB::table('orders')->get();

        foreach ($orders as $order) {
            //create order_ittem for each order
            DB::table('order_items')->insert([
                'order_id'=> $order->id,
                'product_id'=> $order->product_id,
                'quantity'=>$order->quantity,
                'price'=>$order->price,
                'subtotal'=>$order->price * $order->quantity,
                'created_at'=> $order->created_at,
                'updated_at'=> $order->updated_at
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //Delete all order items
        DB::table('order_items')->truncate();
    }
};
