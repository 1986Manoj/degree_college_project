<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('class_subject_allocations', function (Blueprint $table) {
            $table->id();

            // Length ko 50-100 tak limit kar dein
            $table->string('class_slug', 100);
            $table->string('subject_slug', 100);
            $table->string('medium', 50);
            $table->string('stream', 50)->nullable();
            $table->string('side', 50)->nullable();

            $table->string('group_name')->nullable();
            $table->integer('sort_order')->default(0);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_subject_allocations');
    }
};
