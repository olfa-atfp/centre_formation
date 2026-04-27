<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apprenants', function (Blueprint $table) {
            $table->string('specialite')->nullable()->after('photo_profil');
            $table->string('diplome')->nullable()->after('specialite');
        });
    }

    public function down(): void
    {
        Schema::table('apprenants', function (Blueprint $table) {
            $table->dropColumn(['specialite', 'diplome']);
        });
    }
};