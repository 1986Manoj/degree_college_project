<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('fee_discount_requests', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no');
            $table->string('fees_slug');
            $table->decimal('actual_fees', 10, 2);
            $table->decimal('discount_amount', 10, 2);
            $table->text('reason')->nullable();
            $table->json('active_months'); // Stores array like ["Apr", "May"]

            // Status tracking
            $table->enum('admin_approved_status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->text('admin_remark')->nullable();
            $table->timestamp('admin_approved_date')->nullable();

            $table->string('requested_by_staff_id');
            $table->timestamps(); // Adds created_at and updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('fee_discount_requests');
    }
};
