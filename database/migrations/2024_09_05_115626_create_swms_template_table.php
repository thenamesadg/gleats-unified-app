<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('swms_template', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->json('template_structure');
            $table->unsignedBigInteger('created_by')->after('template_structure');
            $table->integer('swms_template_id');
            $table->string('title');
            $table->string('description');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('swms_template');
    }
};
