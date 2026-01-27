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
        Schema::table('orders', function (Blueprint $table) {
            //Drop foreign key
            $table->dropForeign(['product_id']);
            //Drop columns
            $table->dropColumn(['product_id','quantity', 'price']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('product_id')->after('order_number')->constrained('product_listing');
            $table->integer('quantity')->after('product_id');
            $table->decimal('price', 10, 2)->after('quantity');
        });
    }
};
