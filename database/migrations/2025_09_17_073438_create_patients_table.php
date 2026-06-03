<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('patients', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('patient_id')->constrained('patient_id')->onDelete('cascade');
        $table->string('name');
        $table->string('age');
        $table->date('dob');
        $table->enum('gender', ['male', 'female', 'other']);
        $table->string('consent')->nullable();
        $table->json('medication')->nullable();
        $table->json('othermedication')->nullable();
        $table->date('date_of_baseline');
        $table->string('baseline_image1')->nullable();
        $table->string('baseline_image2')->nullable();
        $table->string('baseline_image3')->nullable();
        $table->date('date_of_followup');
        $table->string('followupprotocol')->nullable();
        $table->string('followup_image1')->nullable();
        $table->string('followup_image2')->nullable();
        $table->string('followup_image3')->nullable();
        $table->date('date_of_final');
        $table->string('finalprotocol')->nullable();
        $table->string('final_image1')->nullable();
        $table->string('final_image2')->nullable();
        $table->string('final_image3')->nullable();
        $table->boolean('reminder_sent')->default(false);
        $table->string('iga_score1')->nullable();
        $table->string('pruritus_score1')->nullable();
        $table->string('iga_score2')->nullable();
        $table->string('pruritus_score2')->nullable();
        $table->string('iga_score3')->nullable();
        $table->string('pruritus_score3')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
