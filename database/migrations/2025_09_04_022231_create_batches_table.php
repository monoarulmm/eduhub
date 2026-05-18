<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(); // Batch name/code
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->string('price')->nullable();
            $table->string('offer_price')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();

            $table->string('type')->default('offline')->nullable();

            // Links
            $table->string('course_id')->nullable();
            $table->integer('max_students')->nullable(); // Maximum allowed students
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['product_id']);
        });
        Schema::dropIfExists('batches');
    }
};
