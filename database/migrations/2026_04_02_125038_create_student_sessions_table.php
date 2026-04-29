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
        Schema::create('student_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no'); // class in that session
            $table->string('class_roll_no'); // class in that session
            $table->string('class'); // class in that session
            $table->string('section');
            $table->string('medium');
            $table->string('stream');
            $table->string('side');
            $table->string('session'); // eg: 2025-2026
            $table->float('obtained_marks')->nullable(); // optional, if exam based
            $table->float('maximum_marks')->nullable();
            $table->float('percentage')->nullable();
            $table->enum('promotion_status', ['promoted','retained','graduated'])->default('promoted');
            $table->date('promotion_date')->nullable();
            $table->decimal('total_balance_fees', 10, 2)->default(0.00); // Total pending fees
            $table->decimal('total_balance_transport_fees', 10, 2)->default(0.00); // Total pending transport fees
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
        Schema::dropIfExists('student_sessions');
    }
};
