<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->increments('prescription_id');
            $table->unsignedInteger('medical_record_id');
            $table->string('medication_name', 100); // added: not in original ERD
            $table->string('dosage', 100);          // added: not in original ERD
            $table->text('instructions')->nullable(); // added: not in original ERD
            $table->softDeletesTz();
            $table->foreign('medical_record_id')->references('medical_record_id')->on('medical_records');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
