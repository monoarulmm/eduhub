<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();

            $table->json('batch_ids')->nullable(); // multiple batch IDs stored as JSON

            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->enum('type', ['weekly', 'monthly', 'special']);
            $table->date('exam_date')->nullable();
            $table->integer('total_marks')->default(100);
            $table->boolean('online')->default(true);
            $table->text('instructions')->nullable();
            $table->string('title'); // Exam name
            $table->decimal('fee', 8, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
