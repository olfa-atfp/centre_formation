<?php

namespace App\Http\Controllers;

use App\Models\Formateur;
use App\Models\Apprenant;
use Illuminate\Http\Request;

class FormateurController extends Controller
{
    public function index()
    {
        $formateurs = Formateur::with('user', 'formations', 'sessions')
                               ->latest()
                               ->paginate(10);
        return view('formateurs.index', compact('formateurs'));
    }

    public function show(Formateur $formateur)
    {
        $formateur->load('user', 'formations', 'sessions.formation');
        return view('formateurs.show', compact('formateur'));
    }

    public function edit(Formateur $formateur)
    {
        return view('formateurs.edit', compact('formateur'));
    }

    public function update(Request $request, Formateur $formateur)
    {
        $request->validate([
            'experience'    => 'nullable|string|max:255',
            'disponibilite' => 'boolean',
            'specialite'    => 'nullable|string|max:255',
            'adresse'       => 'nullable|string|max:255',
            'biographie'    => 'nullable|string',
        ]);

        $formateur->update($request->only(
            'experience', 'disponibilite', 'specialite', 'adresse', 'biographie'
        ));

        return redirect()->route('admin.formateurs.show', $formateur)
                         ->with('success', 'Profil formateur mis à jour.');
    }

    public function destroy(Formateur $formateur)
    {
        $user = $formateur->user;
        $formateur->delete();
        $user->delete();

        return redirect()->route('admin.formateurs.index')
                         ->with('success', 'Formateur supprimé avec succès.');
    }

    // ── Sessions assignées au formateur connecté ──────────────────────────────

    public function mesSessions()
    {
        $formateur = auth()->user()->formateur;
        $sessions  = $formateur->sessions()
                               ->with('formation')
                               ->latest()
                               ->paginate(10);
        return view('formateurs.sessions', compact('sessions'));
    }

    // ── Liste des apprenants d'un formateur ───────────────────────────────────

    public function apprenants(Formateur $formateur)
    {
        $apprenants = Apprenant::whereHas('inscriptions', function ($query) use ($formateur) {
            $query->whereIn('session_id', $formateur->sessions->pluck('id'));
        })->with('user')->paginate(10);

        return view('formateurs.apprenants', compact('formateur', 'apprenants'));
    }

    // ── Profil du formateur connecté ──────────────────────────────────────────

    public function monProfil()
    {
        $formateur = auth()->user()->formateur;
        return view('formateurs.profil', compact('formateur'));
    }

    public function updateProfil(Request $request)
    {
        $formateur = auth()->user()->formateur;

        $request->validate([
            'experience'    => 'nullable|string|max:255',
            'disponibilite' => 'boolean',
            'specialite'    => 'nullable|string|max:255',
            'adresse'       => 'nullable|string|max:255',
            'biographie'    => 'nullable|string',
        ]);

        $formateur->update($request->only(
            'experience', 'disponibilite', 'specialite', 'adresse', 'biographie'
        ));

        return back()->with('success', 'Profil mis à jour.');
    }

    // ── Mes apprenants (formateur connecté) ──────────────────────────────────
public function mesApprenants()
{
    $formateur = auth()->user()->formateur;

    // Charger les sessions du formateur d'abord
    $formateur->load('sessions');

    $sessionIds = $formateur->sessions->pluck('id');

    $apprenants = Apprenant::whereHas('inscriptions', function ($query) use ($sessionIds) {
        $query->whereIn('session_id', $sessionIds);
    })->with(['user', 'inscriptions' => function($query) use ($sessionIds) {
        $query->whereIn('session_id', $sessionIds)
              ->with('session.formation');
    }])->paginate(15);

    return view('formateurs.mes-apprenants', compact('apprenants'));
}
}