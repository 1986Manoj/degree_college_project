<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryCategoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_category', function (Blueprint $table) {
            $table->id(); // ID column as Integer (auto increment)
            $table->string('category_name'); // Varchar for category_name
            $table->string('description')->nullable(); // Varchar for description (nullable if needed)
            $table->timestamps(); // Adds created_at and updated_at columns
            $table->softDeletes(); // Adds deleted_at column
            $table->string('created_by')->nullable(); // Varchar for created_by
            $table->string('updated_by')->nullable(); // Varchar for updated_by
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_category');
    }
}
