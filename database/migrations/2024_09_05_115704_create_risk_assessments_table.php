<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRiskAssessmentsTable extends Migration
{
    public function up()
    {
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->string('riskassessment_id')->unique();
            $table->string('completed_by_name');
            $table->unsignedBigInteger('completed_by_id');
            $table->string('completed_by_contact_number');
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('job_id');
            $table->string('site_address');
            $table->date('expiry_date');
            $table->boolean('signed');
            $table->json('risk_data')->nullable();
            $table->json('worker_data')->nullable();
            $table->timestamps();
        });        
    }

    public function down()
    {
        Schema::dropIfExists('risk_assessments');
    }
}
