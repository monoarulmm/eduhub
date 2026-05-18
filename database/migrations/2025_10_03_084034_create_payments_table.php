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
        Schema::create('payments', function (Blueprint $table) {
             $table->id();
        
            $table->unsignedBigInteger('student_id')->nullable(); // studentadmit এর সাথে সম্পর্ক

            // ✅ foreign key ঠিক করা হলো
            $table->foreign('student_id')
                  ->references('id')
                  ->on('studentadmits')
                  ->onDelete('cascade');


            
            

            // Guest info for reference
            $table->string('guest_name')->nullable();
            $table->string('admit_code')->nullable();
            $table->string('fee_type')->nullable();  
                  
         
            $table->decimal('amount', 10, 2);
            $table->integer('year')->nullable();// কোন বছরের ফি
            $table->string('month')->nullable();   // মাসভিত্তিক হলে
            $table->string('week')->nullable();    // সাপ্তাহিক হলে
            $table->date('paid_at')->nullable();
            $table->string('payment_method')->nullable(); // cash, bkash, bank ইত্যাদি

            $table->string('course')->nullable();
            $table->string('batch')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
