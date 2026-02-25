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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('noms_prenoms', 200);
            $table->date('date_de_naissance')->nullable();
            $table->string('lieu_de_naissance', 200)->nullable();
            $table->string('sexe')->nullable();
            $table->string('profession', 200)->nullable();
            $table->string('adresse', 255)->nullable();
            $table->string('ethnie', 150)->nullable();
            $table->string('situation_matrimoniale', 195)->nullable();

            // Champs longs → TEXT
            $table->text('motif_de_consultation')->nullable();
            $table->text('histoire_de_la_maladie')->nullable();
            $table->text('antecedents')->nullable();
            $table->text('examen_clinique')->nullable();
            $table->text('resume_syndromique')->nullable();
            $table->text('hypothese_diagnostic')->nullable();
            $table->text('paraclinique')->nullable();
            $table->text('biologie')->nullable();
            $table->text('imagerie')->nullable();
            $table->text('anopath')->nullable();
            $table->text('diagnostic_positif')->nullable();
            $table->text('conduite_a_tenir')->nullable();

            $table->text('te')->nullable();
            $table->text('poids')->nullable();
            $table->text('taille')->nullable();
            $table->text('pouls')->nullable();
            $table->text('tension_arterielle')->nullable();
            $table->text('glycemie')->nullable();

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
