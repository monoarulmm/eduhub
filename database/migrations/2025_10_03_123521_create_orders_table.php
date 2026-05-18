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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->decimal('total', 10, 2)->default(0);


            $table->string('payment_number')->nullable();
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->string('transaction_id')->nullable();
            
            // delivery info (only for physical products)
            $table->string('type')->default('product');
            $table->string('email')->nullable();
            $table->string('shipping_name')->nullable();
            $table->string('shipping_phone')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('shipping_status')->default('pending'); // pending, shipped, delivered

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
