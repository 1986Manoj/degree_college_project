<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('class_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('staff_id'); // e.g. Class 10
            $table->string('class_name'); // e.g. Class 10
            $table->string('section');    // e.g. A, B
            $table->string('medium');     // e.g. Art, Bio, Commerce, Math, All
            $table->timestamps();
            $table->softDeletes(); // adds deleted_at column
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_assignments');
    }
};
