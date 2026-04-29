<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyLeaveForStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_leave_for_staff', function (Blueprint $table) {
            $table->id();
            $table->string('staff_id');
            $table->string('staff_full_name');
            $table->string('leave_type');
            $table->string('reason');
            $table->string('discription', 500);
            $table->date('from_date');
            $table->date('to_date')->nullable();
            $table->string('from_time')->nullable();
            $table->string('to_time')->nullable();
            $table->enum('approved_by_principal_status', ['PENDING', 'YES', 'NO', 'REVERT'])->default('PENDING');
            $table->date('principal_approved_date')->nullable();
            $table->string('principal_note', 500)->nullable();
            $table->enum('approved_by_admin', ['PENDING', 'YES', 'NO', 'REVERT'])->default('PENDING');
            $table->date('admin_approved_date')->nullable();
            $table->string('admin_note', 500)->nullable();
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
        Schema::dropIfExists('apply_leave_for_staff');
    }
}
