<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SessionFormation extends Model
{
    // Pointe vers la table 'sessions_formation' (évite le conflit avec 'sessions' Laravel)
    protected $table = 'sessions_formation';

    protected $fillable = [
        'formation_id',
        'date_debut',
        'date_fin',
        'lieu',
        'horaire',
        'capacite_max',
        'statut',
        'est_en_ligne',
    ];

    protected function casts(): array
    {
        return [
            'date_debut'   => 'date',
            'date_fin'     => 'date',
            'est_en_ligne' => 'boolean',
            'capacite_max' => 'integer',
        ];
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function formateurs(): BelongsToMany
    {
        return $this->belongsToMany(Formateur::class, 'formateur_session', 'session_id', 'formateur_id');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'session_id');
    }

    public function apprenants(): BelongsToMany
    {
        return $this->belongsToMany(Apprenant::class, 'inscriptions', 'session_id', 'apprenant_id')
                    ->withPivot('statut', 'mode_paiement', 'est_payee', 'date_inscription')
                    ->withTimestamps();
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Nombre de places restantes.
     */
    public function placesRestantes(): int
    {
        $inscrits = $this->inscriptions()->whereIn('statut', ['en_attente', 'validee'])->count();
        return max(0, $this->capacite_max - $inscrits);
    }

    /**
     * Vérifie si la session est complète.
     */
    public function estComplete(): bool
    {
        return $this->placesRestantes() === 0;
    }

    /**
     * Ouvre les inscriptions.
     */
    public function ouvrirInscriptions(): void
    {
        $this->update(['statut' => 'ouverte']);
    }

    /**
     * Ferme les inscriptions.
     */
    public function fermerInscriptions(): void
    {
        $this->update(['statut' => 'fermee']);
    }
}
