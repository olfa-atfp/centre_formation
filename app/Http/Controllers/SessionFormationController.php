<?php

namespace App\Http\Controllers;

use App\Models\SessionFormation;
use App\Models\Formation;
use App\Models\Formateur;
use Illuminate\Http\Request;

class SessionFormationController extends Controller
{
    public function index()
    {
        $sessions = SessionFormation::with('formation', 'formateurs.user')
                                    ->latest()
                                    ->paginate(10);
        return view('sessions.index', compact('sessions'));
    }

    public function create()
    {
        $formations = Formation::all();
        $formateurs = Formateur::with('user')->get();
        return view('sessions.create', compact('formations', 'formateurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'date_debut'   => 'required|date|after_or_equal:today',
            'date_fin'     => 'required|date|after:date_debut',
            'lieu'         => 'nullable|string|max:255',
            'horaire'      => 'nullable|string|max:100',
            'capacite_max' => 'required|integer|min:1|max:500',
            'statut'       => 'required|in:planifiee,ouverte,fermee,annulee,terminee',
            'est_en_ligne' => 'boolean',
            'formateurs'   => 'nullable|array',
            'formateurs.*' => 'exists:formateurs,id',
        ]);

        $session = SessionFormation::create($request->except(['formateurs', '_token']));

        if ($request->filled('formateurs')) {
            $session->formateurs()->sync($request->formateurs);
        }

        return redirect()->route('admin.sessions.index')
                         ->with('success', 'Session créée avec succès.');
    }

    public function show(SessionFormation $session)
    {
        $session->load('formation', 'formateurs.user', 'inscriptions.apprenant.user');
        return view('sessions.show', compact('session'));
    }

    public function edit(SessionFormation $session)
    {
        $formations         = Formation::all();
        $formateurs         = Formateur::with('user')->get();
        $formateursAssignes = $session->formateurs->pluck('id')->toArray();
        return view('sessions.edit', compact('session', 'formations', 'formateurs', 'formateursAssignes'));
    }

    public function update(Request $request, SessionFormation $session)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'date_debut'   => 'required|date',
            'date_fin'     => 'required|date|after:date_debut',
            'lieu'         => 'nullable|string|max:255',
            'horaire'      => 'nullable|string|max:100',
            'capacite_max' => 'required|integer|min:1|max:500',
            'statut'       => 'required|in:planifiee,ouverte,fermee,annulee,terminee',
            'est_en_ligne' => 'boolean',
            'formateurs'   => 'nullable|array',
            'formateurs.*' => 'exists:formateurs,id',
        ]);

        $session->update($request->except(['formateurs', '_token', '_method']));
        $session->formateurs()->sync($request->formateurs ?? []);

        return redirect()->route('admin.sessions.show', $session)
                         ->with('success', 'Session mise à jour.');
    }

    public function destroy(SessionFormation $session)
    {
        $session->delete();

        return redirect()->route('admin.sessions.index')
                         ->with('success', 'Session supprimée avec succès.');
    }

    // ── Actions métier ────────────────────────────────────────────────────────

    public function ouvrir(SessionFormation $session)
    {
        $session->ouvrirInscriptions();
        return back()->with('success', 'Inscriptions ouvertes.');
    }

    public function fermer(SessionFormation $session)
    {
        $session->fermerInscriptions();
        return back()->with('success', 'Inscriptions fermées.');
    }

    public function notifierParticipants(Request $request, SessionFormation $session)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $session->inscriptions()
                ->where('statut', 'validee')
                ->with('apprenant.user')
                ->get()
                ->each(function ($inscription) use ($request) {
                    // $inscription->apprenant->user->notify(new SessionNotification($request->message));
                });

        return back()->with('success', 'Participants notifiés.');
    }
}