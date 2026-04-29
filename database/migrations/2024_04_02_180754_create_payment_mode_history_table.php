<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentModeHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_mode_history', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no')->unique();
            $table->enum('payment_mode', ['cash', 'cheque', 'upi']);
            $table->string('cheque_number')->nullable();
            $table->date('cheque_issue_date')->nullable();
            $table->string('upi_transaction_number')->nullable();
            $table->dateTime('upi_transaction_datetime')->nullable();
            $table->decimal('amount', 10, 2);
            $table->decimal('fine', 10, 2)->default(0);
            $table->string('roll_no');
            $table->string('submitted_by')->nullable();
            $table->unsignedBigInteger('added_by'); // Assuming the user ID will be stored
            $table->foreign('added_by')->references('id')->on('users'); // Adjust 'users' with your actual users table name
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
        Schema::dropIfExists('payment_mode_history');
    }
}
