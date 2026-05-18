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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            // 🔹 Nullable product_id (for course orders)
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade');

            // 🔹 Nullable batch_id (for course orders)
            $table->foreignId('batch_id')->nullable()->constrained()->onDelete('cascade');

            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2)->default(0);

            // 🔹 type column to distinguish product or course
            $table->string('type')->default('product');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
