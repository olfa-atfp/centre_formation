<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscription extends Model
{
    protected $fillable = [
        'apprenant_id',
        'session_id',
        'date_inscription',
        'statut',
        'mode_paiement',
        'est_payee',
    ];

    protected function casts(): array
    {
        return [
            'date_inscription' => 'datetime',
            'est_payee'        => 'boolean',
        ];
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function apprenant(): BelongsTo
    {
        return $this->belongsTo(Apprenant::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(SessionFormation::class, 'session_id');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function valider(): void
    {
        $this->update(['statut' => 'validee']);
    }

    public function annuler(): void
    {
        $this->update(['statut' => 'annulee']);
    }

    public function refuser(): void
    {
        $this->update(['statut' => 'refusee']);
    }

    public function marquerPayee(): void
    {
        $this->update(['est_payee' => true]);
    }

    public function sInscrire(SessionFormation $session): bool
    {
        if ($session->estComplete()) {
            return false;
        }

        $this->update([
            'session_id'       => $session->id,
            'date_inscription' => now(),
            'statut'           => 'en_attente',
        ]);

        return true;
    }
}
