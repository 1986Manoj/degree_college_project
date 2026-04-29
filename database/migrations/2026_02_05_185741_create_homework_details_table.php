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
        Schema::create('homework_details', function (Blueprint $table) {
            $table->id();

            // Link to the main 'homeworks' table
            $table->foreignId('homework_id')
                  ->constrained('homeworks') // Specifies the table to link to
                  ->onDelete('cascade');    // If a homework is deleted, its details are also deleted

            $table->unsignedBigInteger('chapter_id');
            $table->string('chapter_name');
            $table->text('exercise'); // e.g., "Ex 1.1, Questions 1-5"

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
        Schema::dropIfExists('homework_details');
    }
};
