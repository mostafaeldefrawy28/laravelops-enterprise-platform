<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('content', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->unsignedBigInteger('catagory')->nullable();
        $table->string('name')->nullable();
        $table->string('name_ar')->nullable();
        $table->text('descreption')->nullable();
        $table->text('descreption_ar')->nullable();
        $table->string('image')->nullable();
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
        Schema::dropIfExists('content');
    }
}
