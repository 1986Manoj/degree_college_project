<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddmissionEnquiryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addmission_enquiry', function (Blueprint $table) {
            $table->id();
            $table->string('father_name', 100);
            $table->string('mother_name', 100)->nullable();
            $table->string('contact_no', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('relationship_with_student', 100)->nullable();
            $table->string('student_name', 100);
            $table->string('current_class', 100);
            $table->string('enquiry_for_class', 100);
            $table->string('current_school', 100)->nullable();
            $table->enum('enquiry_status', ['PENDING', 'TAKE_REG_FORM', 'COMPLETED'])->default('PENDING');
            $table->string('how_to_know_about_us', 100)->nullable();
            $table->string('address', 100)->nullable();
            $table->string('created_by', 100);
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('addmission_enquiry');
    }
}
