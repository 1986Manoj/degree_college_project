<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectsTable extends Migration
{
    public function up()
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('subject_name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('stream')->default('NONE');
            $table->enum('is_optional', ['YES', 'NO'])->default('NO');
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->timestamps();
            $table->softDeletes(); //Soft delete column
        });
    }
    public function down()
    {
        Schema::dropIfExists('subjects');
    }
}
