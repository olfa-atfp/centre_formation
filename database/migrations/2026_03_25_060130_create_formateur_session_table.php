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
         Schema::create('formateur_session', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formateur_id')
                  ->constrained('formateurs')
                  ->cascadeOnDelete();
            $table->foreignId('session_id')
                  ->constrained('sessions_formation')
                  ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['formateur_id', 'session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formateur_session');
    }
};
