<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateFeeTypesTable extends Migration
{
    public function up()
    {
        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->string('fees_name', 255)->unique();
            $table->string('fees_slug', 255)->unique();
            $table->string('for_months', 255)->nullable();
            $table->string('session', 255)->nullable();
            $table->enum('for_student', ['NEW','OLD','ALL'])->default('NEW');
            $table->string('for_classes', 255)->nullable();
            $table->enum('fees_type', ['One Time Fees', 'Recurring Fees'])->default('Recurring Fees');
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Add this line for soft deletes
        });
    }

    public function down()
    {
        Schema::dropIfExists('feetypes');
    }
}
