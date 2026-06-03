<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scorads_v1s', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('patient_id');
            
            // SCORAD fields (integers, including 0)
            $table->integer('head_and_neck')->default(0);
            $table->integer('upper_limbs_left')->default(0);
            $table->integer('upper_limbs_right')->default(0);
            $table->integer('lower_limbs_left')->default(0);
            $table->integer('lower_limbs_right')->default(0);
            $table->integer('anterior_trunk')->default(0);
            $table->integer('back')->default(0);
            $table->integer('genitals')->default(0);

            $table->integer('redness')->default(0);
            $table->integer('swelling')->default(0);
            $table->integer('oozing_crusting')->default(0);
            $table->integer('scratch_marks')->default(0);
            $table->integer('skin_thickening')->default(0);
            $table->integer('dryness')->default(0);

            $table->integer('itch')->default(0);
            $table->integer('sleeplessness')->default(0);

            // New field for final calculated score
            $table->float('score')->default(0);

            $table->timestamps();

            // Foreign key relations (optional)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scorads_v1s');
    }
};
