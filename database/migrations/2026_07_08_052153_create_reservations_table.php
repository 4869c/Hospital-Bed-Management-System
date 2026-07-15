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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->date('prevu');
            $table->date('date_admission_prevue');
            $table->date('date_sortie_prevue');
            $table->string('statut', 50);
            $table->foreignId('id_patient')->constrained('patients')->onDelete('cascade');
            $table->foreignId('id_lit')->constrained('lits')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
