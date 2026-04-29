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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no');
            $table->string('pic')->nullable();
            $table->date('admission_date')->nullable();
            $table->string('reg_id')->nullable();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('student_full_name')->nullable();
            $table->enum('gender',['M', 'F', 'O']);
            $table->enum('category',['GEN', 'SC', 'ST', 'OBC', 'EWS', 'OTH'])->default('GEN');
            $table->date('dob')->nullable();
            $table->enum('religion',['HINDU', 'MUSLIM', 'CHRISTIAN', 'SIKHS', 'BODH', 'JAIN','OTH'])->default('HINDU');
            $table->enum('group',['GENERAL','STAFF','PHY_HAND','SIBLING'])->default('GENERAL');
            $table->enum('blood_group',['A', 'B', 'AB' , 'O'])->nullable();
            $table->string('adhar_no')->nullable();
            $table->string('pen_no')->nullable();
            $table->string('address')->nullable();
            $table->string('district')->nullable();
            $table->string('state')->nullable();
            $table->string('email')->nullable();
            $table->string('guar_name')->nullable();
            $table->string('guar_contact')->nullable();
            $table->string('guar_email')->nullable();
            $table->string('father_name');
            $table->string('father_contact')->nullable();
            $table->string('father_email')->nullable();
            $table->string('mother_name');
            $table->string('class');
            $table->enum('section',['A','B','C','D','E','F'])->default('A');
            $table->enum('side',['MATH','BIO','SCIENCE','AGRICULTURE','HOME SCIENCE','ART','COMMERCE'])->nullable();
            $table->enum('medium',['HINDI','ENGLISH'])->default('HINDI');
            $table->enum('transport',['YES','NO'])->default('NO');
            $table->string('transport_pick_location')->nullable();
            $table->string('route')->nullable();
            $table->string('session');
            $table->string('nationality')->default('INDIAN');
            $table->enum('active_status',['YES','NO'])->default('YES'); // Added the active_status column
            $table->string('updated_by')->nullable();
            $table->enum('house_group',['RED','YELLOW','GREEN','BLUE','SAFFRON'])->default('RED');
            $table->string('prev_school')->nullable();
            $table->string('prev_school_class')->nullable();
            $table->enum('tc',['YES','NO'])->default('NO');
            $table->string('pin_code')->nullable();
            $table->string('father_adhar_no')->nullable();
            $table->string('u_dise_no')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->date('transport_start_date')->nullable();
            $table->date('transport_months')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
};
