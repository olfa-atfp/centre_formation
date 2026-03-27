<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApprenantController extends Controller
{
    public function index()
    {
        $apprenants = Apprenant::with('user')
                               ->latest()
                               ->paginate(10);
        return view('apprenants.index', compact('apprenants'));
    }

    public function show(Apprenant $apprenant)
    {
        $apprenant->load('user', 'inscriptions.session.formation');
        return view('apprenants.show', compact('apprenant'));
    }

    public function edit(Apprenant $apprenant)
    {
        return view('apprenants.edit', compact('apprenant'));
    }

    public function update(Request $request, Apprenant $apprenant)
    {
        $request->validate([
            'niveau_etudes'  => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date|before:today',
            'telephone'      => 'nullable|string|max:20',
            'adresse'        => 'nullable|string|max:255',
            'statut'         => 'required|in:actif,inactif,suspendu',
            'photo_profil'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(
            'niveau_etudes', 'date_naissance', 'telephone', 'adresse', 'statut'
        );

        if ($request->hasFile('photo_profil')) {
            if ($apprenant->photo_profil) {
                Storage::disk('public')->delete($apprenant->photo_profil);
            }
            $data['photo_profil'] = $request->file('photo_profil')
                                            ->store('photos/apprenants', 'public');
        }

        $apprenant->update($data);

        return redirect()->route('admin.apprenants.show', $apprenant)
                         ->with('success', 'Profil apprenant mis à jour.');
    }

    public function destroy(Apprenant $apprenant)
    {
        if ($apprenant->photo_profil) {
            Storage::disk('public')->delete($apprenant->photo_profil);
        }

        $user = $apprenant->user;
        $apprenant->delete();
        $user->delete();

        return redirect()->route('admin.apprenants.index')
                         ->with('success', 'Apprenant supprimé avec succès.');
    }

    // ── Catalogue formations (vue apprenant) ──────────────────────────────────

    public function catalogue()
    {
        $formations = \App\Models\Formation::with('sessionsActives')
                                           ->paginate(12);
        return view('apprenants.catalogue', compact('formations'));
    }

    // ── Mes inscriptions (apprenant connecté) ─────────────────────────────────

    public function mesInscriptions()
    {
        $apprenant    = auth()->user()->apprenant;
        $inscriptions = $apprenant->inscriptions()
                                  ->with('session.formation')
                                  ->latest()
                                  ->paginate(10);
        return view('apprenants.inscriptions', compact('inscriptions'));
    }

    // ── Modifier son propre profil ────────────────────────────────────────────

    public function monProfil()
    {
        $apprenant = auth()->user()->apprenant;
        return view('apprenants.profil', compact('apprenant'));
    }

    public function updateProfil(Request $request)
    {
        $apprenant = auth()->user()->apprenant;

        $request->validate([
            'niveau_etudes'  => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date|before:today',
            'telephone'      => 'nullable|string|max:20',
            'adresse'        => 'nullable|string|max:255',
            'photo_profil'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('niveau_etudes', 'date_naissance', 'telephone', 'adresse');

        if ($request->hasFile('photo_profil')) {
            if ($apprenant->photo_profil) {
                Storage::disk('public')->delete($apprenant->photo_profil);
            }
            $data['photo_profil'] = $request->file('photo_profil')
                                            ->store('photos/apprenants', 'public');
        }

        $apprenant->update($data);

        return back()->with('success', 'Profil mis à jour.');
    }

    public function dashboard()
{
    $apprenant = auth()->user()->apprenant;

    if (!$apprenant) {
      //  abort(403, 'Aucun profil apprenant trouvé.');
        return redirect()->route('login')->with('error', 'Profil apprenant introuvable.');
    }

    return view('apprenants.index', compact('apprenant'));
}
}