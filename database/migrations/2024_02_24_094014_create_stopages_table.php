<?php
// database/migrations/yyyy_mm_dd_create_stopages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStopagesTable extends Migration
{
    public function up()
    {
        Schema::create('stopages', function (Blueprint $table) {
            $table->id();
            $table->string('route');
            $table->string('stopage_name');
            $table->float('distance');
            $table->string('charges');
            $table->string('slug');
            $table->time('time'); // Adding the 'time' column
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stopages');
    }
}
