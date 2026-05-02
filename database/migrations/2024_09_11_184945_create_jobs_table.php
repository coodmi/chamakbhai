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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('user_id => Recruiter primary key (id)');
            $table->string('logo')->comment('job picture');
            $table->string('title');
            $table->string('slug');
            $table->string('experience');
            $table->unsignedBigInteger('salary_id')->comment('salary_id => Salary Primary KEY');
            $table->unsignedBigInteger('dept_id')->comment('dept_id => Department Primary KEY');
            $table->unsignedBigInteger('role_id')->nullable()->comment('role_id => role Primary KEY');
            $table->unsignedBigInteger('company_id')->comment('company_id => company Primary KEY');
            $table->string('location');
            $table->text('descriptions');
            $table->longText('job_descriptions');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
