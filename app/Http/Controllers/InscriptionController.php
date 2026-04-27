<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\SessionFormation;
use App\Models\Apprenant;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function index()
    {
        $inscriptions = Inscription::with('apprenant.user', 'session.formation')
                                   ->latest()
                                   ->paginate(15);
        return view('inscriptions.index', compact('inscriptions'));
    }

    public function create()
    {
        $sessions   = SessionFormation::with('formation')
                                      ->where('statut', 'ouverte')
                                      ->get();
        $apprenants = Apprenant::with('user')->get();
        return view('inscriptions.create', compact('sessions', 'apprenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'apprenant_id'  => 'required|exists:apprenants,id',
            'session_id'    => 'required|exists:sessions_formation,id',
            'mode_paiement' => 'nullable|string|max:50',
        ]);

        // Vérifier doublon
        $existe = Inscription::where('apprenant_id', $request->apprenant_id)
                              ->where('session_id', $request->session_id)
                              ->exists();

        if ($existe) {
            return back()->withErrors(['session_id' => 'Cet apprenant est déjà inscrit à cette session.']);
        }

        // Vérifier les places disponibles
        $session = SessionFormation::findOrFail($request->session_id);
        if ($session->estComplete()) {
            return back()->withErrors(['session_id' => 'Cette session est complète.']);
        }

        Inscription::create([
            'apprenant_id'    => $request->apprenant_id,
            'session_id'      => $request->session_id,
            'date_inscription'=> now(),
            'statut'          => 'en_attente',
            'mode_paiement'   => $request->mode_paiement,
        ]);

        return redirect()->route('admin.inscriptions.index')
                         ->with('success', 'Inscription créée avec succès.');
    }

    public function show(Inscription $inscription)
    {
        $inscription->load('apprenant.user', 'session.formation');
        return view('inscriptions.show', compact('inscription'));
    }

    public function edit(Inscription $inscription)
    {
        $sessions   = SessionFormation::with('formation')->get();
        $apprenants = Apprenant::with('user')->get();
        return view('inscriptions.edit', compact('inscription', 'sessions', 'apprenants'));
    }

    public function update(Request $request, Inscription $inscription)
    {
        $request->validate([
            'statut'        => 'required|in:en_attente,validee,annulee,refusee',
            'mode_paiement' => 'nullable|string|max:50',
            'est_payee'     => 'boolean',
            

        ]);

        $inscription->update($request->only('statut', 'mode_paiement', 'est_payee'));

        return redirect()->route('inscriptions.show', $inscription)
                         ->with('success', 'Inscription mise à jour.');
    }

    public function destroy(Inscription $inscription)
    {
        $inscription->delete();

        return redirect()->route('admin.inscriptions.index')
                         ->with('success', 'Inscription supprimée avec succès.');
    }

    // ── Actions métier ────────────────────────────────────────────────────────

    public function valider(Inscription $inscription)
    {
        $inscription->valider();
        return back()->with('success', 'Inscription validée.');
    }

    public function annuler(Inscription $inscription)
    {
        $inscription->annuler();
        return back()->with('success', 'Inscription annulée.');
    }

    public function refuser(Inscription $inscription)
    {
        $inscription->refuser();
        return back()->with('success', 'Inscription refusée.');
    }

    public function marquerPayee(Inscription $inscription)
    {
        $inscription->marquerPayee();
        return back()->with('success', 'Paiement enregistré.');
    }

    // ── Inscription depuis la vue apprenant ───────────────────────────────────

    public function inscrire(Request $request)
{
    $request->validate([
        'session_id'     => 'required|exists:sessions_formation,id',
        'telephone'      => 'nullable|string|max:20',
        'niveau_etudes'  => 'nullable|string|max:100',
        'adresse'        => 'nullable|string|max:255',
        'motivation'     => 'nullable|string|max:1000',
        'specialite' => 'nullable|string|max:150',
        'diplome'    => 'nullable|string|max:150',

    ]);

    $user      = auth()->user();
    $apprenant = $user->apprenant;

    // Créer le profil apprenant s'il n'existe pas
    if (!$apprenant) {
        $apprenant = \App\Models\Apprenant::create([
            'user_id' => $user->id,
            'statut'  => 'actif',
        ]);
    }

    // Mettre à jour les infos du profil
    $apprenant->update([
        'telephone'     => $request->telephone     ?? $apprenant->telephone,
        'niveau_etudes' => $request->niveau_etudes ?? $apprenant->niveau_etudes,
        'adresse'       => $request->adresse       ?? $apprenant->adresse,
        'specialite'    => $request->specialite    ?? $apprenant->specialite,  
        'diplome'       => $request->diplome       ?? $apprenant->diplome,   
    ]);

    $session = \App\Models\SessionFormation::findOrFail($request->session_id);

    if ($session->estComplete()) {
        return back()->withErrors(['session_id' => 'Cette session est complète.']);
    }

    $existe = \App\Models\Inscription::where('apprenant_id', $apprenant->id)
                                      ->where('session_id', $session->id)
                                      ->exists();

    if ($existe) {
        return redirect()->route('course')
                         ->with('info', 'Vous êtes déjà inscrit à cette session.');
    }

    \App\Models\Inscription::create([
        'apprenant_id' => $apprenant->id,
        'session_id'   => $session->id,
        'statut'       => 'en_attente',
        'date_inscription' => now(),
    ]);

    return redirect()->route('apprenant.mes-inscriptions')
                     ->with('success', 'Inscription envoyée avec succès ! En attente de validation.');
}

    public function annulerMaInscription(Inscription $inscription)
    {
        // Vérifier que c'est bien l'apprenant connecté
        if ($inscription->apprenant_id !== auth()->user()->apprenant?->id) {
            abort(403);
        }

        $inscription->annuler();

        return back()->with('success', 'Inscription annulée.');
    }

    public function showForm($sessionId)
{
    $session = \App\Models\SessionFormation::with('formation')->findOrFail($sessionId);
    $apprenant = auth()->user()->apprenant;

    // Vérifier si déjà inscrit
    if ($apprenant) {
        $dejaInscrit = \App\Models\Inscription::where('apprenant_id', $apprenant->id)
                                               ->where('session_id', $session->id)
                                               ->exists();
        if ($dejaInscrit) {
            return redirect()->route('course')
                             ->with('info', 'Vous êtes déjà inscrit à cette session.');
        }
    }

    return view('apprenants.inscription-form', compact('session'));
}
}
