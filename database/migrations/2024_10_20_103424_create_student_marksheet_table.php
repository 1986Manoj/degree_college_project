<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentMarksheetTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_marksheet', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no', 100);
            $table->string('name', 100);
            $table->string('father_name', 100);
            $table->string('class', 100);
            $table->string('section', 100);
            $table->string('mother_name', 100);
            $table->date('dob');
            $table->string('address', 100);
            $table->string('pic', 100)->nullable(); // Assuming pic is optional
            $table->string('attendance', 100);
            $table->string('remark', 100)->nullable(); // Assuming remark is optional
            $table->string('session', 100);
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
        Schema::dropIfExists('student_marksheet');
    }
}
