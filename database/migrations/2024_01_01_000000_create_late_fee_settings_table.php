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
        Schema::create('late_fee_settings', function (Blueprint $table) {
            $table->id();
            $table->string('session');
            $table->integer('due_day_of_month')->comment('Day of the month when fee is due (e.g., 10)');
            $table->decimal('amount', 10, 2)->comment('Late fee amount');
            $table->enum('frequency', ['DAILY', 'FIXED'])->default('FIXED')->comment('DAILY or FIXED amount');
            $table->enum('active_status', ['YES', 'NO'])->default('YES');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('late_fee_settings');
    }
};
