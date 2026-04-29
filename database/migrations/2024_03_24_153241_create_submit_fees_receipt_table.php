<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubmitFeesReceiptTable extends Migration
{
    public function up()
    {
        Schema::create('submit_fees_receipt', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no');
            $table->string('for_month');
            $table->string('roll_no');
            $table->string('name');
            $table->string('fees_type');
            $table->decimal('actual_fees', 10, 2);
            $table->enum('fees_submit_status', ['PAID', 'PARTIALLY', 'PENDING']);
            $table->decimal('paid_amount', 10, 2);
            $table->decimal('due_amount', 10, 2);
            $table->decimal('total_pay_now', 10, 2);
            $table->date('date_of_submit');
            $table->string('submitted_by');
            $table->decimal('discount', 10, 2)->nullable();
            $table->text('remark')->nullable();
            $table->string('session');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('submit_fees_receipt');
    }
}
