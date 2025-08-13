<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSwmsTable extends Migration
{
    public function up()
    {
        Schema::create('swms', function (Blueprint $table) {
            $table->id();
            $table->string('swms_id')->unique();
            $table->foreignId('swms_template_id')->constrained('swms_template')->onDelete('cascade');
            $table->foreignId('completed_by_id')->constrained('users')->onDelete('cascade');
            $table->string('completed_by_name');
            $table->string('completed_by_contact_number');
            $table->foreignId('client_id'); //Constraint should be here
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            $table->string('site_address');
            $table->date('expiry_date');
            //$table->string('swms_title');
            //$table->string('swms_description');
            $table->boolean('signed');
            $table->json('swms_data')->nullable();
            $table->json('worker_data')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('swms');
    }
}