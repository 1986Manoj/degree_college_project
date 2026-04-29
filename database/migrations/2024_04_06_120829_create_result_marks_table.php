<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultMarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_marks', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no');
            $table->string('class');
            $table->string('subject');
            $table->integer('ut_1_or_internal_1_marks');
            $table->integer('term_1_or_external_1_marks');
            $table->integer('ut_2_or_internal_2_marks');
            $table->integer('term_2_or_external_2_marks');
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
        Schema::dropIfExists('result_marks');
    }
}
