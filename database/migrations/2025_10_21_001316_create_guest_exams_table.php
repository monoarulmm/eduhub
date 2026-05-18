<!-- <?php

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
        Schema::create('guest_exams', function (Blueprint $table) {
            $table->id();
              
            $table->string('name');
            $table->string('phone');
            $table->string('dept')->nullable(); // 🔹 nullable করা ভালো (কখনও dept নাই থাকতে পারে)
            
            $table->json('exam_ids')->nullable(); // 🔹 null allow করা হলো
            $table->json('marks')->nullable(); // 🔹 null allow করা হলো
            $table->decimal('total_fee', 10, 2)->default(0); // 🔹 default 0, যাতে error না দেয়
            
            
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            
            $table->string('transaction_id')->nullable();
            $table->string('payment_number')->nullable();
            $table->string('subject')->nullable();// physics, chemistry, math, english, dept

            $table->string('mcq')->nullable();
            $table->string('written')->nullable();
            $table->string('result')->nullable();

            $table->string('admit_code')->unique()->nullable(); // 🔹 create সময় auto generate করতে পারো
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guest_exams');
    }
};
