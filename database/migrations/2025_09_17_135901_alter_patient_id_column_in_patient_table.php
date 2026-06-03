<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign('patient_patient_id_foreign');

            // Change column type
            $table->string('patient_id', 20)->change();
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->integer('patient_id')->change();

            // Re-add foreign key (adjust referenced table/column as needed)
            $table->foreign('patient_id')->references('patient_id')->on('patient_id')->onDelete('cascade');
        });
    }
};
