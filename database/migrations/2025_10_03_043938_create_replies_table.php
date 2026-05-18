<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('replies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');

            // comment এর সাথে relation
            $table->unsignedBigInteger('comment_id');

            $table->text('reply_text');


            // Foreign Key set করা
            $table->foreign('comment_id')
                ->references('id')
                ->on('comments')
                ->onDelete('cascade'); // comment delete হলে reply ও delete হবে


        

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('replies');
    }
};
