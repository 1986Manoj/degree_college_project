<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id(); // Automatically creates a primary key column named 'id'.
            $table->string('notification_for', 20);
            $table->string('title', 100);
            $table->string('message', 500);
            $table->string('image', 100)->nullable();
            $table->date('date_of_active')->nullable();
            $table->string('created_by', 100);
            $table->string('for_class', 100)->nullable();
            $table->string('for_section', 100)->nullable();
            $table->string('recp_ids', 2000);

            // Add timestamps and soft delete support
            $table->timestamps(); // Adds 'created_at' and 'updated_at'
            $table->softDeletes(); // Adds 'deleted_at' for soft deletion
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}
