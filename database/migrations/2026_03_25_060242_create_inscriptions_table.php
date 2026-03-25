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
       Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apprenant_id')
                  ->constrained('apprenants')
                  ->cascadeOnDelete();
            $table->foreignId('session_id')
                  ->constrained('sessions_formation')
                  ->cascadeOnDelete();
            $table->dateTime('date_inscription');
            $table->enum('statut', [
                'en_attente',
                'validee',
                'annulee',
                'refusee',
            ])->default('en_attente');
            $table->string('mode_paiement')->nullable();  // carte | virement | especes
            $table->boolean('est_payee')->default(false);
            $table->timestamps();

            // Un apprenant ne peut s'inscrire qu'une seule fois par session
            $table->unique(['apprenant_id', 'session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
