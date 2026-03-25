<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['nom', 'description'];

    // ── Constantes ───────────────────────────────────────────────────────────
    const ADMINISTRATEUR = 'administrateur';
    const FORMATEUR      = 'formateur';
    const APPRENANT      = 'apprenant';

    // ── Relations ────────────────────────────────────────────────────────────
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
