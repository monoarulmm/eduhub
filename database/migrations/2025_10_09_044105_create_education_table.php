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
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            



            $table->text('title')->nullable();
            $table->foreignId('batch_id')->nullable()->constrained()->onDelete('set null'); // optional batch
            $table->text('image')->nullable();
            $table->text('f_video')->nullable();
            $table->text('y_video')->nullable();
            $table->text('g_video')->nullable();
            $table->text('z_video')->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
