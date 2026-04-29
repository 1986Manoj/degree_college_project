<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffTable extends Migration
{
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('pic');
            $table->string('staff_id');
            $table->date('joining_date')->nullable();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->enum('gender', ['M', 'F', 'O'])->default('M');
            $table->enum('category', ['GEN', 'SC', 'ST', 'OBC', 'EWS', 'OTH'])->default('GEN');
            $table->date('dob');
            $table->enum('religion', ['HINDU', 'MUSLIM', 'CHRISTIAN', 'SIKHS', 'BODH', 'JAIN', 'OTH'])->default('HINDU');
            $table->enum('bloodGroup', ['A+','A-','B+','B-','AB+','AB-','O+','O-'])->default('A+');

            $table->string('nationality');
            $table->string('adhar_no');
            $table->string('address');
            $table->string('district');
            $table->string('state');
            $table->string('contact_no');
            $table->string('email');
            $table->string('post')->nullable();
            $table->string('extra_qualification')->nullable();
            $table->unsignedInteger('experience')->nullable();
            $table->string('salary')->nullable();
            $table->enum('active_status', ['PENDING','PENDING_FOR_PRINCIPAL','PENDING_FOR_ADMIN','ACTIVE','INACTIVE'])->default('PENDING');
            $table->string('bank_name')->nullable();
            $table->string('bank_branch_name');
            $table->string('bank_account_no');
            $table->string('bank_branch_ifsc_code');
            $table->enum('staff_pay_roll_type',['PAY_ON_ROLL', 'PAY_OFF_ROLL', 'DAILY','HOURLY'])->default('PAY_OFF_ROLL');
            $table->string('epfo_account_no')->nullable();
            $table->string('pan_no')->nullable();
            $table->string('subject_expertise')->nullable();
            $table->string('updated_by')->nullable();
            $table->string('expertInSubjects')->nullable();
            $table->string('lastQualification')->nullable();
            $table->softDeletes(); //Soft delete column
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('staff');
    }
}
