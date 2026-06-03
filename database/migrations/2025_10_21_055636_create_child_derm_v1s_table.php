<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_derm_v1s', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('patient_id');
            
            // SCORAD fields (integers, including 0)
            $table->string('scratchy_1')->default(0);
            $table->string('embarrassed_2')->default(0);
            $table->string('friendships_3')->default(0);
            $table->string('special_clothes_4')->default(0);
            $table->string('going_out_5')->default(0);
            $table->string('swimming_6')->default(0);
            $table->string('last_week_7')->default(0);
            $table->string('school_work_7_1')->nullable();
            $table->string('holiday_7_2')->nullable();
            $table->string('teasing_8')->default(0);
            $table->string('sleep_9')->default(0);
            $table->string('treatment_10')->default(0);
        

            // New field for final calculated score
            $table->string('score')->default(0);

            $table->timestamps();

            // Foreign key relations (optional)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_derm_v1s');
    }
};
