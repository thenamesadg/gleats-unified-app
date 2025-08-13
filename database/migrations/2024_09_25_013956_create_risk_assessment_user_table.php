<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRiskAssessmentUserTable extends Migration
{
    public function up()
    {
        Schema::create('risk_assessment_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('risk_assessment_id');
            $table->unsignedBigInteger('user_id');
            $table->boolean('signed')->default(false); // Whether the user has signed the risk assessment
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('risk_assessment_id')->references('id')->on('risk_assessments')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Ensure uniqueness of each user and risk assessment combination
            $table->unique(['risk_assessment_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('risk_assessment_user');
    }
}
