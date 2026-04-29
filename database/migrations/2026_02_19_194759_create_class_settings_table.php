<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_settings', function (Blueprint $table) {
            $table->id();
            // JSON column to store multiple classes like [6, 7, 8]
            $table->json('class_names');

            /** * JSON structure for subject_data will be:
             * [
             * {"subject_id": 1, "order": 1, "is_optional": false, "group_name": "SST"},
             * {"subject_id": 2, "order": 2, "is_optional": false, "group_name": "SST"}
             * ]
             */
            $table->json('subject_data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_settings');
    }
};
