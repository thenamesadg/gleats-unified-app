<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSWMSUserTable extends Migration
{
    public function up()
    {
        Schema::create('swms_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('swms_id');
            $table->unsignedBigInteger('user_id');
            $table->boolean('signed')->default(false); // Whether the user has signed the risk assessment
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('swms_id')->references('id')->on('swms')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Ensure uniqueness of each user and risk assessment combination
            $table->unique(['swms_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('swms_user');
    }
}
