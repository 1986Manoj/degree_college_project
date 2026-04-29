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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->text('logo')->nullable();
            $table->enum('school_status', ['ACTIVE', 'INACTIVE'])->default('INACTIVE');
            $table->text('school_name');
            $table->text('slug');
            $table->text('address');
            $table->text('registration_no');
            $table->text('city');
            $table->text('state');
            $table->text('zip')->nullable();
            $table->text('email');
            $table->text('mobile_no');
            $table->text('fax_no')->nullable();
            $table->text('school_class_limit')->default('TWELVE')->nullable();
            $table->enum('student_module', ['YES', 'NO'])->default('NO');
            $table->enum('staff_module', ['YES', 'NO'])->default('NO');
            $table->enum('fees_module', ['YES', 'NO'])->default('NO');
            $table->enum('inventory_module', ['YES', 'NO'])->default('NO');
            $table->enum('transport_module', ['YES', 'NO'])->default('NO');
            $table->enum('attendance_module', ['YES', 'NO'])->default('NO');
            $table->enum('exam_module', ['YES', 'NO'])->default('NO');
            $table->enum('hostel_module', ['YES', 'NO'])->default('NO');
            $table->enum('library_module', ['YES', 'NO'])->default('NO');
            $table->text('contact1_name');
            $table->text('contact2_name')->nullable();
            $table->text('contact1_job_title');
            $table->text('contact2_job_title')->nullable();
            $table->text('contact1_phone');
            $table->text('contact2_phone')->nullable();
            $table->text('contact1_email');
            $table->text('contact2_email')->nullable();
            $table->text('contact1_password');
            $table->text('contact2_password')->nullable();
            $table->string('updated_by')->nullable();
            $table->softDeletes(); // Soft Deletes column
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
        Schema::dropIfExists('schools');
    }
};
