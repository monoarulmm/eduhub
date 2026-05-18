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
        Schema::create('official_costs', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string(column: 'fee_type');   // Room-Rent Fee, Electriciy Fee, Daily_Cost fee,others ইত্যাদি
            $table->text(column: 'fee_desc');   
            $table->decimal('amount', 10, 2);
            $table->string(column: 'month')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('official_costs');
    }
};
