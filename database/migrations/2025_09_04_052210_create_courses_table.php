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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            $table->string('category')->nullable();

            // Link to instructor in members table
            $table->foreignId('member_id')->nullable()->constrained('members')->onDelete('set null');

            $table->integer('lesson')->nullable();
            $table->string('length')->nullable();
            $table->string('class')->nullable();
            $table->string('practice_sheet')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
