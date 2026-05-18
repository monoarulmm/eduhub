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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            
            $table->string('logo')->nullable();
            $table->string('facebook')->nullable();
            


            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_img')->nullable();


            $table->string('about_title')->nullable();
            $table->text('about_description')->nullable();
            $table->string('about_img')->nullable();

            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
