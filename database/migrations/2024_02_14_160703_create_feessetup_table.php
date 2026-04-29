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
        Schema::create('feessetup', function (Blueprint $table) {
            $table->id();
            $table->string('classes', 255);
            $table->string('slug', 255)->unique();
            $table->string('for_months', 255);
            $table->string('medium', 255);
            $table->string('side', 255); // Replace with appropriate choices if 'side' has specific options
            $table->string('fees_name', 255);
            $table->decimal('general_fees', 10, 2);
            $table->decimal('staff_fees', 10, 2);
            $table->decimal('phy_hand_fees', 10, 2);
            $table->decimal('sibling_fees', 10, 2)->nullable();
            $table->string('session', 50);
            $table->string('description', 500)->nullable();
            $table->enum('active_status', ['YES', 'NO'])->default('YES');
            $table->enum('allow_discount', ['YES', 'NO'])->default('YES');
            $table->softDeletes(); // Add 'deleted_at' column for soft deletes
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('feessetup');
    }
};
