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
        Schema::create('formateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->unique()                          // 1 user = 1 profil formateur max
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->string('experience')->nullable();
            $table->boolean('disponibilite')->default(true);
            $table->string('specialite')->nullable();
            $table->string('adresse')->nullable();
            $table->text('biographie')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formateurs');
    }
};
