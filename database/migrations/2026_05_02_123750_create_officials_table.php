<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('officials', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('position');
        $table->string('contact')->nullable();
        $table->string('image_path')->nullable(); 
        $table->integer('order')->default(0); 
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('officials');
}
};