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
            $table->string('painful_stinging_1')->default(0);
            $table->string('self_conscious_2')->default(0);
            $table->string('shopping_3')->default(0);
            $table->string('clothes_4')->default(0);
            $table->string('social_leisure_5')->default(0);
            $table->string('sport_6')->default(0);
            $table->string('last_week_7')->default(0);
            $table->string('working_studying_7_1')->nullable();
            $table->string('partner_relatives_8')->default(0);
            $table->string('sexual_difficulties_9')->default(0);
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
        Schema::dropIfExists('derm_v1s');
    }
};
