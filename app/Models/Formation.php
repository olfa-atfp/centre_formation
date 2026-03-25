<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Formation extends Model
{
    protected $fillable = [
        'titre',
        'description',
        'duree_totale',
        'niveau',
        'prerequis',
        'tarif',
        'image_couverture',
    ];

    protected function casts(): array
    {
        return [
            'tarif'       => 'decimal:2',
            'duree_totale'=> 'integer',
        ];
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function sessions(): HasMany
    {
        return $this->hasMany(SessionFormation::class, 'formation_id');
    }

    public function formateurs(): BelongsToMany
    {
        return $this->belongsToMany(Formateur::class, 'formateur_formation');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retourne uniquement les sessions avec le statut 'ouverte'.
     */
    public function sessionsActives(): HasMany
    {
        return $this->hasMany(SessionFormation::class, 'formation_id')
                    ->where('statut', 'ouverte');
    }

    /**
     * Retourne le nombre total d'apprenants inscrits à cette formation.
     */
    public function getNombreApprenants(): int
    {
        return Inscription::whereHas('session', function ($q) {
            $q->where('formation_id', $this->id);
        })->where('statut', 'validee')->count();
    }
}
