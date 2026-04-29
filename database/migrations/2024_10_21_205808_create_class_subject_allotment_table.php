<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassSubjectAllotmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('class_subject_allotments', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Name of the setting
            $table->json('classes'); // Storing classes as JSON or a serialized string
            $table->string('stream'); // Stream like 'Science', 'Commerce', etc.
            $table->json('subjects'); // Storing subjects as JSON
            $table->unsignedBigInteger('created_by'); // ID of the user who created the record
            $table->timestamps(); // created_at and updated_at timestamps
            // Foreign key for 'created_by'
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('class_subject_allotments');
    }
}
