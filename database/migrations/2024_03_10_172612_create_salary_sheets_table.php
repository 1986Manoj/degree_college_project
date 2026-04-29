<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalarySheetsTable extends Migration
{
    public function up()
    {
        Schema::create('salary_sheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_id');
            $table->integer('for_month');
            $table->integer('for_year');
            $table->integer('total_taken_leaves');
            $table->integer('total_working_days');
            $table->integer('total_holidays');
            $table->integer('total_full_days');
            $table->integer('total_half_days');
            $table->decimal('per_day_salary', 10, 2);
            $table->decimal('granted_salary', 10, 2);
            $table->decimal('total_full_days_salary', 10, 2);
            $table->decimal('considerable_full_days_salary', 10, 2);
            $table->decimal('considerable_half_days_salary', 10, 2);
            $table->decimal('cut_salary_for_full_days', 10, 2);
            $table->decimal('cut_salary_for_half_days', 10, 2);
            $table->decimal('total_pay_salary', 10, 2);
            $table->string('add_by');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salary_sheets');
    }
}
