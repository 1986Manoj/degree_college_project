<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportCardSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_card_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('classes')->nullable();
            $table->string('stream')->nullable();
            $table->string('subject')->nullable();
            $table->integer('sequence_no')->nullable();
            $table->string('ut_or_internal_marks')->default('0');
            $table->string('term_or_external_marks')->default('0');
            $table->enum('practical_status', ['YES', 'NO'])->default('NO');
            $table->unsignedBigInteger('added_by'); // Assuming the user ID will be stored
            $table->foreign('added_by')->references('id')->on('users'); // Adjust 'users' with your actual users table name
            $table->timestamps();
            $table->softDeletes(); //Soft delete column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_card_settings');
    }
}
