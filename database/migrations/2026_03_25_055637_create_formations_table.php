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
       Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->unsignedInteger('duree_totale')->nullable();    // en heures
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance'])->default('debutant');
            $table->text('prerequis')->nullable();
            $table->decimal('tarif', 8, 2)->unsigned()->nullable(); // ex: 1500.00
            $table->string('image_couverture')->nullable();          // chemin relatif storage/
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
