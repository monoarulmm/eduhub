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
        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->text('question');
            $table->enum('type', ['mcq', 'written'])->default('mcq');
            $table->json('options')->nullable();
            $table->string('correct_answer')->nullable();
            $table->float('marks', 4, 2)->default(1);
            $table->float('time', 4, 2)->default(1); // প্রতি প্রশ্নের সময় (মিনিটে)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_questions');
    }
};
