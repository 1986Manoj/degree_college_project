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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('job_title',['SUPER_ADMIN','TEACHER','ASSISTANT_TEACHER','PRINCIPAL','VICE_PRINCIPAL','ACADEMIC_COORDINATOR','ADMIN','OFFICE_MANAGER','ACCOUNTANT','DRIVER','OFFICE_BOY','MAINTENANCE_WORKER','SUPER_ADMIN_PENDING','STUDENT'])->default('SUPER_ADMIN_PENDING');
            $table->enum('active_status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('updated_by')->nullable();
            $table->string('pic')->nullable();
            $table->string('staff_id')->nullable();
            $table->string('roll_no')->nullable();
            $table->enum('online_status', ['ACTIVE', 'INACTIVE'])->default('INACTIVE');
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
