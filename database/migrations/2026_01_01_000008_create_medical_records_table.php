<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->increments('medical_record_id');
            $table->unsignedInteger('appointment_id')->unique();
            $table->unsignedInteger('author_doctor_id');
            $table->text('diagnosis');
            $table->text('treatment');
            $table->text('notes')->nullable();
            $table->softDeletesTz();
            $table->foreign('appointment_id')->references('appointment_id')->on('appointments');
            $table->foreign('author_doctor_id')->references('doctor_id')->on('doctors');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
