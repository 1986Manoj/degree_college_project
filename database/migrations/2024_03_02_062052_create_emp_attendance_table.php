<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpAttendanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emp_attendance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empid');
            $table->datetime('time');
            $table->string('verify_mode');
            $table->string('name')->nullable();
            $table->string('inout');
            $table->string('event');
            $table->text('note')->nullable();
            $table->enum('add_by', ['IMPORT', 'SYSTEM'])->default('SYSTEM');
            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop the table
        Schema::dropIfExists('emp_attendance');
    }
}
