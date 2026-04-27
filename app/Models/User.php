<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
// les champs que tu peux remplir via User::create([...]).
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'photo',
    ];
//Ces champs ne seront jamais exposés dans les réponses JSON ou API.
    protected $hidden = [
        'password',
        'remember_token',
    ];
//Cela permet à Laravel de hasher automatiquement le mot de passe lors de la création ou mise à jour d’un utilisateur.
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);//Chaque utilisateur appartient à un rôle.
    }

    public function formateur(): HasOne
    {
        return $this->hasOne(Formateur::class);//Un utilisateur peut être soit un formateur, soit un apprenant.
    }

    public function apprenant(): HasOne
    {
        return $this->hasOne(Apprenant::class);
    }

    // ── Helpers rôle ─────────────────────────────────────────────────────────
   //hasRole() → vérifie si l’utilisateur a un rôle spécifique.
    public function hasRole(string $role): bool
    {
        return $this->role?->nom === $role;
    }

    public function isAdministrateur(): bool
    {
        return $this->hasRole(Role::ADMINISTRATEUR);
    }

    public function isFormateur(): bool
    {
        return $this->hasRole(Role::FORMATEUR);
    }

    public function isApprenant(): bool
    {
        return $this->hasRole(Role::APPRENANT);
    }
}
