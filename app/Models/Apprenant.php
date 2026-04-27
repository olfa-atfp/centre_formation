<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Apprenant extends Model
{
    protected $fillable = [
        'user_id',
        'niveau_etudes',
        'date_naissance',
        'telephone',
        'adresse',
        'statut',
        'photo_profil',
        'specialite',   
        'diplome', 
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    public function sessions(): BelongsToMany
    {
        return $this->belongsToMany(SessionFormation::class, 'inscriptions', 'apprenant_id', 'session_id')
                    ->withPivot('statut', 'mode_paiement', 'est_payee', 'date_inscription')
                    ->withTimestamps();
    }

    public function formations(): BelongsToMany
    {
        return $this->belongsToMany(Formation::class, 'inscriptions', 'apprenant_id', 'session_id')
                    ->join('sessions_formation', 'sessions_formation.id', '=', 'inscriptions.session_id')
                    ->select('formations.*')
                    ->distinct();
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function isActif(): bool
    {
        return $this->statut === 'actif';
    }
}
