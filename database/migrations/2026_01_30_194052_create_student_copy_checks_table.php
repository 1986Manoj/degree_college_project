<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_copy_checks', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id');
            $table->integer('chapter_id');
            $table->string('roll_no');
            $table->enum('copy_status', ['YES', 'NO'])->default('NO');
            $table->integer('writing_rating')->default(0);
            $table->integer('grammar_rating')->default(0);
            $table->integer('neatness_rating')->default(0);
            $table->integer('updated_by')->nullable();
            $table->timestamps();

            // Unique constraint taaki ek student ka ek chapter ke liye ek hi record rahe
            $table->unique(['student_id', 'chapter_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_copy_checks');
    }
};
