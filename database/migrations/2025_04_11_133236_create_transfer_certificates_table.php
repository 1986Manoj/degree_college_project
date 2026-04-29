<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transfer_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no')->unique();
            $table->string('pen_no')->nullable();
            $table->string('apaar_id')->nullable();
            $table->string('sr_no')->nullable();
            $table->string('udies_no')->nullable();
            $table->string('pupil_name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('nationality');
            $table->string('religion')->nullable();
            $table->string('category')->nullable();
            $table->date('dob');
            $table->string('dob_in_words')->nullable();
            $table->enum('last_class_result', ['Passed', 'Failed'])->nullable();
            $table->string('subjects')->nullable();
            $table->string('last_class')->nullable();
            $table->string('last_school_board')->nullable();
            $table->enum('is_promoted_to_next_class', ['Yes', 'No'])->default('No');
            $table->boolean('is_paid_all_dues')->default(false);
            $table->enum('have_concession', ['Yes', 'No'])->default('No');
            $table->enum('is_ncc_scout_guide', ['Yes', 'No'])->default('No');
            $table->date('last_date')->nullable();
            $table->text('reason_leaving')->nullable();
            $table->integer('total_working_days')->nullable();
            $table->integer('present_days')->nullable();
            $table->string('general_conduct')->nullable();
            $table->text('remarks')->nullable();
            $table->date('issue_date')->nullable();
            $table->string('issue_by');
            $table->integer('print_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_certificates');
    }
};
