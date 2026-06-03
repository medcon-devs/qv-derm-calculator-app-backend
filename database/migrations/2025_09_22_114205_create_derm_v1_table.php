<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('derm_v1s', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('patient_id');
            
            // SCORAD fields (integers, including 0)
            $table->string('eczema_related_symptoms_1')->default(0);
            $table->string('episodes_of_itching_2')->default(0);
            $table->string('how_bothered_3')->default(0);
            $table->string('staying_asleep_4')->default(0);
            $table->string('daily_activities_5')->default(0);
            $table->string('mood_or_emotions_6')->default(0);
        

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
        Schema::dropIfExists('derm_v1s');
    }
};
