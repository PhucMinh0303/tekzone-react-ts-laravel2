<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('request_id')->unique();
            $table->text('request_payload');
            $table->string('customer_name');
            $table->string('customer_phone', 11);
            $table->string('delivery_method', 20);
            $table->string('address');
            $table->string('city')->nullable();
            $table->text('note')->nullable();
            $table->string('coupon_code', 20)->nullable();
            $table->json('items');
            $table->decimal('subtotal', 18, 2);
            $table->decimal('discount', 18, 2);
            $table->decimal('total', 18, 2);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_orders');
    }
};
