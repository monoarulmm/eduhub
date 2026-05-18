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
        Schema::create('studentadmits', function (Blueprint $table) {
            $table->id();
            // Student basic info
            $table->string('name')->nullable();
            $table->string('email')->nullable()->unique(); // নতুন

            $table->string('c_gpa')->nullable();
            $table->string('f_name')->nullable();
            $table->string('m_name')->nullable();
            $table->string('n_id')->nullable();
            $table->string('b_id')->nullable();
            $table->date('date')->nullable();  //date of birth student
            
            $table->string('image')->nullable();
            $table->string('image2')->nullable(); //signeture

            $table->string('stu_id')->unique();
            $table->string('g_phone')->nullable();
            $table->string('phone')->nullable();
            $table->string('gender')->nullable();

            // Enrollment info
            $table->foreignId('batch_id')->nullable()->constrained('batches')->onDelete('set null'); // batch_id ব্যবহার
            $table->foreignId('course_id')->nullable()->constrained('courses')->onDelete('set null'); // batch_id ব্যবহার

            // present Address
            $table->string('present_village')->nullable();
            $table->string('present_post')->nullable();
            $table->string('present_post_code')->nullable();
            $table->string('present_upazila')->nullable();
            $table->string('present_district')->nullable();
            $table->string('present_division')->nullable();

            // permanent Address
            $table->string('permanent_village')->nullable();
            $table->string('permanent_post')->nullable();
            $table->string('permanent_post_code')->nullable();
            $table->string('permanent_upazila')->nullable();
            $table->string('permanent_district')->nullable();
            $table->string('permanent_division')->nullable();

        

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('studentadmits');
    }
};
