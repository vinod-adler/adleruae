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
        Schema::create('candidate_adlers', function (Blueprint $table) {
            $table->id();
            $table->string('job_name');
            $table->string('name');
            $table->string('mobile');
            $table->string('phone')->nullable();
            $table->string('email');
            $table->string('marital_status')->nullable();
            $table->string('gender')->nullable();
            $table->text('address')->nullable();
            $table->string('street1')->nullable();
            $table->string('street2')->nullable();
            $table->string('city')->nullable();
            $table->string('zip')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('lastemployer');
            $table->string('skills')->nullable();
            $table->string('qualification');
            $table->integer('e_years')->nullable();
            $table->integer('e_month')->nullable();
            $table->string('lastjobtitle');
            $table->string('noticeperiod')->nullable();
            $table->string('currentsalary');
            $table->string('expected_salary')->nullable();
            $table->string('resume'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_adlers');
    }
};
