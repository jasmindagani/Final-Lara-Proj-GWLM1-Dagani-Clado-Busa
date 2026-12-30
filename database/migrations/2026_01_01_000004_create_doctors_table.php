<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->increments('doctor_id');
            $table->unsignedInteger('user_id')->unique();
            $table->unsignedInteger('specialty_id');
            $table->string('license_number', 50);
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->boolean('is_active')->default(true);
            $table->foreign('user_id')->references('user_id')->on('users');
            $table->foreign('specialty_id')->references('specialty_id')->on('specialties');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
