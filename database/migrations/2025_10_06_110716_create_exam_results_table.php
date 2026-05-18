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
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();

            // Unique code to search
            $table->string('result_code')->unique();

            // Exam relation
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');

            // Student (nullable for guest)
            $table->foreignId('student_id')->nullable()->constrained('studentadmits')->onDelete('cascade');

            // Guest info
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();
            $table->string('guest_phone')->nullable();

            // Marks & grade
            $table->float('marks', 5, 2)->nullable();
            $table->string('grade')->nullable();
            $table->timestamps(); // <--- Add this
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_results');
    }
};
