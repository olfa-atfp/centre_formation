<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Formateur extends Model
{
    protected $fillable = [
        'user_id',
        'experience',
        'disponibilite',
        'specialite',
        'adresse',
        'biographie',
    ];

    protected function casts(): array
    {
        return [
            'disponibilite' => 'boolean',
        ];
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function formations(): BelongsToMany
    {
        return $this->belongsToMany(Formation::class, 'formateur_formation');
    }

    public function sessions(): BelongsToMany
    {
        return $this->belongsToMany(SessionFormation::class, 'formateur_session', 'formateur_id', 'session_id');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retourne les apprenants inscrits dans toutes les sessions de ce formateur.
     */
    public function apprenants()
    {
        return Apprenant::whereHas('inscriptions', function ($query) {
            $query->whereIn('session_id', $this->sessions->pluck('id'));
        });
    }
}
