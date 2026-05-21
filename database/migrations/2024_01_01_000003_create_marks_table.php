<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarksTable extends Migration
{
    public function up()
    {
        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->string('applicant_names');
            $table->string('position_names');
            $table->integer('score');
            $table->timestamps();
            
            // Foreign Keys
            $table->foreign('applicant_names')->references('applicant_names')->on('applicants')->onDelete('cascade');
            $table->foreign('position_names')->references('position_name')->on('job_positions')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('marks');
    }
}