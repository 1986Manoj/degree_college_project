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
    Schema::create('chapter_progress_trackers', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('chapter_id'); // ID from subject_chapters table
        $table->string('class_slug');
        $table->string('section');
        $table->string('medium');
        $table->string('stream')->default('ALL');
        $table->string('side')->default('ALL'); // 🔹 Added Side column

        // Progress tracking fields
        $table->string('status')->default('NOT_STARTED'); // NOT_STARTED, IN_PROGRESS, COMPLETED, DELAYED
        $table->integer('completion')->default(0); // 0 to 100 percentage
        $table->date('actual_completion_date')->nullable();
        $table->text('delayed_reason')->nullable();
        $table->string('copy_checked')->default('NO'); // YES, NO
        $table->string('session');
        $table->string('updated_by'); // Staff ID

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
        Schema::dropIfExists('chapter_progress_trackers');
    }
};
