<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('daily_vehicle_meter_update', function (Blueprint $table) {
            $table->id();

            $table->string('vehicle_no', 50);
            $table->decimal('curr_km_reading', 10, 2);
            $table->decimal('curr_fuel_reading', 10, 2);

            $table->decimal('average', 8, 2)->nullable(); // average mileage

            $table->dateTime('datetime');

            $table->unsignedBigInteger('created_by');

            $table->timestamps();

            $table->index('vehicle_no');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_vehicle_meter_update');
    }
};
