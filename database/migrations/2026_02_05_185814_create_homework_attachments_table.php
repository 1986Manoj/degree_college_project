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
        Schema::create('homework_attachments', function (Blueprint $table) {
            $table->id();

            // Link to the main 'homeworks' table
            $table->foreignId('homework_id')
                  ->constrained('homeworks')
                  ->onDelete('cascade'); // If a homework is deleted, its images are also deleted

            // Path where the image is stored on the server
            $table->string('file_path');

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
        Schema::dropIfExists('homework_attachments');
    }
};
