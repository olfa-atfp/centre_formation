<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Formateur;
use App\Models\Apprenant;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les rôles (déjà insérés par la migration)
        $roleAdmin     = Role::where('nom', 'administrateur')->first();
        $roleFormateur = Role::where('nom', 'formateur')->first();
        $roleApprenant = Role::where('nom', 'apprenant')->first();

        // ── Administrateur ───────────────────────────────────────────────────
        User::create([
            'name'     => 'Admin Principal',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id'  => $roleAdmin->id,
        ]);

        // ── Formateur ────────────────────────────────────────────────────────
        $userFormateur = User::create([
            'name'     => 'Jean Dupont',
            'email'    => 'formateur@example.com',
            'password' => Hash::make('password'),
            'role_id'  => $roleFormateur->id,
        ]);

        Formateur::create([
            'user_id'       => $userFormateur->id,
            'experience'    => '5 ans',
            'disponibilite' => true,
            'specialite'    => 'Développement Web',
            'adresse'       => '10 Rue de la Paix, Tunis',
            'biographie'    => 'Expert Laravel et Vue.js avec 5 ans d\'expérience professionnelle.',
        ]);

        // ── Apprenant ────────────────────────────────────────────────────────
        $userApprenant = User::create([
            'name'     => 'Marie Martin',
            'email'    => 'apprenant@example.com',
            'password' => Hash::make('password'),
            'role_id'  => $roleApprenant->id,
        ]);

        Apprenant::create([
            'user_id'        => $userApprenant->id,
            'niveau_etudes'  => 'Bac+2',
            'date_naissance' => '1998-05-12',
            'telephone'      => '+216 20 000 000',
            'adresse'        => '5 Avenue Habib Bourguiba, Tunis',
            'statut'         => 'actif',
        ]);
    }
}
