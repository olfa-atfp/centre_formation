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
       Schema::create('apprenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->unique()                          // 1 user = 1 profil apprenant max
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->string('niveau_etudes')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('telephone', 20)->nullable();
            $table->string('adresse')->nullable();
            $table->enum('statut', ['actif', 'inactif', 'suspendu'])->default('actif');
            $table->string('photo_profil')->nullable();  // chemin relatif storage/
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apprenants');
    }
};
