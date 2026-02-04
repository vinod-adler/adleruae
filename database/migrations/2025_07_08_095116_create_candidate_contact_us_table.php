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
        Schema::create('candidate_contact_us', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_id')->nullable(); 
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('last_employer');
            $table->string('education_qualification')->nullable();
            $table->string('last_job_title')->nullable();
            $table->string('functional_area')->nullable();
            $table->string('current_salary')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_contact_us');
    }
};
