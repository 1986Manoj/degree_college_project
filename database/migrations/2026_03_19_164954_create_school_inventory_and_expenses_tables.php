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
    public function up(): void
    {
        // 1. Categories for both Expenses and Assets
        Schema::create('master_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['Expense', 'Asset', 'Both'])->default('Both');
            $table->timestamps();
        });

        Schema::create('school_assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('asset_name');
            $table->string('barcode')->unique();
            $table->decimal('price', 10, 2);
            $table->date('purchase_date'); // Purchase Date
            $table->integer('warranty_years')->default(0); // Warranty in Years
            $table->integer('guarantee_years')->default(0); // Guarantee in Years
            $table->string('receipt_image')->nullable(); // Bill ki photo
            $table->string('warranty_card_image')->nullable(); // Warranty Card ki photo
            $table->string('location')->nullable();
            $table->enum('status', ['Available', 'Missing', 'Damaged'])->default('Available');
            $table->string('created_by');
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('master_categories');
        });

        // 3. Daily Expenses with Receipt Photo
        Schema::create('daily_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('item_name');
            $table->decimal('amount', 10, 2);
            $table->string('receipt_image')->nullable();
            $table->date('expense_date');
            $table->string('created_by');
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('master_categories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('school_inventory_and_expenses_tables');
    }
};
