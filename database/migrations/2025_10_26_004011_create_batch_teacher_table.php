<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_teacher', function (Blueprint $table) {
            $table->id();

            // 🔹 batch_id as usual
            $table->foreignId('batch_id')
                  ->constrained('batches')
                  ->cascadeOnDelete();

            // 🔹 teacher_id will reference users.teacher_id (not users.id)
            $table->string('teacher_id');

            // ✅ Custom foreign key setup
            $table->foreign('teacher_id')
                  ->references('teacher_id') // users table এর custom column
                  ->on('users')
                  ->cascadeOnDelete();

            $table->timestamps();

            // ✅ prevent duplicate teacher-batch combination
            $table->unique(['batch_id', 'teacher_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_teacher');
    }
};
