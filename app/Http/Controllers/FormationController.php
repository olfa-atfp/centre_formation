<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Formateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormationController extends Controller
{
    // ════════════════════════════════════════════════════════════════════
    //  Méthode index(): Liste paginée des formations avec nb de sessions
    // ════════════════════════════════════════════════════════════════════
    public function index()
    {
        $formations = Formation::withCount('sessions')
                               ->latest()
                               ->paginate(10);
        return view('formations.index', compact('formations'));
    }

     // ════════════════════════════════════════════════════════════════════
    //  Méthode create(): Afficher un formulaire avec sélection des formateurs
    // ════════════════════════════════════════════════════════════════════
    public function create()
    {
        $formateurs = Formateur::with('user')->get();//récupère tous les formateurs with('user') relation avec utilisateur
        return view('formations.create', compact('formateurs'));
    }

    // ════════════════════════════════════════════════════════════════════
    //  Méthode store(): Enregistrer une nouvelle formation dans la base de données
    // ════════════════════════════════════════════════════════════════════
    public function store(Request $request)
    {
        //--------------Validation--------------
        $request->validate([
            'titre'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'duree_totale'     => 'nullable|integer|min:1',
            'niveau'           => 'required|in:debutant,intermediaire,avance',
            'prerequis'        => 'nullable|string',
            'tarif'            => 'nullable|numeric|min:0',
            'image_couverture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'formateurs'       => 'nullable|array',
            'formateurs.*'     => 'exists:formateurs,id',
        ]);

        //--------------Récupération des données--
        $data = $request->except(['image_couverture', 'formateurs', '_token']);//on enlève : image (traitée à part),formateurs (relation)
                                                                                //token (sécurité)
        //--------------Upload image--------------
        if ($request->hasFile('image_couverture')) {
            $data['image_couverture'] = $request->file('image_couverture')
                                                ->store('formations/covers', 'public');//stocke l’image dans :storage/app/public/formations/covers
        }
        //--------------Création--------------
        $formation = Formation::create($data);
//--------------Relation many-to-many--------------
        if ($request->filled('formateurs')) {
            $formation->formateurs()->sync($request->formateurs);//lie formation ↔ formateurs (table pivot)
        }

        return redirect()->route('admin.formations.index')
                         ->with('success', 'Formation créée avec succès.');
    }

 // ════════════════════════════════════════════════════════════════════
    //  Méthode show(): Afficher les détails d’une seule formation
    //charge : formateurs + user  sessions
    //évite les requêtes multiples (optimisation)
    // ════════════════════════════════════════════════════════════════════
    public function show(Formation $formation)
    {
        $formation->load('formateurs.user', 'sessions');
        return view('formations.show', compact('formation'));
    }

    // ════════════════════════════════════════════════════════════════════
    //  Méthode edit(): Afficher le formulaire de modification d’une formation
    //récupère les IDs des formateurs déjà liés
    // ════════════════════════════════════════════════════════════════════
    public function edit(Formation $formation)
    {
        $formateurs         = Formateur::with('user')->get();
        $formateursAssignes = $formation->formateurs->pluck('id')->toArray();
        return view('formations.edit', compact('formation', 'formateurs', 'formateursAssignes'));
    }
// ════════════════════════════════════════════════════════════════════
    //  Méthode Update(): Mettre à jour une formation existante dans la base de données
    //  Appelée quand tu soumets le formulaire Modifier : méthode HTTP : PUT
    // ════════════════════════════════════════════════════════════════════
    
    public function update(Request $request, Formation $formation)
    {
        $request->validate([
            'titre'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'duree_totale'     => 'nullable|integer|min:1',
            'niveau'           => 'required|in:debutant,intermediaire,avance',
            'prerequis'        => 'nullable|string',
            'tarif'            => 'nullable|numeric|min:0',
            'image_couverture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'formateurs'       => 'nullable|array',
            'formateurs.*'     => 'exists:formateurs,id',
        ]);

        $data = $request->except(['image_couverture', 'formateurs', '_token', '_method']);

        if ($request->hasFile('image_couverture')) {
            if ($formation->image_couverture) {
                Storage::disk('public')->delete($formation->image_couverture);//Suppression ancienne image
            }
            $data['image_couverture'] = $request->file('image_couverture')
                                                ->store('formations/covers', 'public');
        }
//Mise à jour
        $formation->update($data);
        $formation->formateurs()->sync($request->formateurs ?? []);

        return redirect()->route('admin.formations.show', $formation)
                         ->with('success', 'Formation mise à jour.');
    }

    // ════════════════════════════════════════════════════════════════════
    //  Méthode destroy(): Supprimer une formation de la base de données
    // ════════════════════════════════════════════════════════════════════
    public function destroy(Formation $formation)
    {
        if ($formation->image_couverture) {
            Storage::disk('public')->delete($formation->image_couverture);
        }

        $formation->delete();

        return redirect()->route('admin.formations.index')
                         ->with('success', 'Formation supprimée avec succès.');
    }
 // ════════════════════════════════════════════════════════════════════
    //  Méthode sessionsActives(): Affiche uniquement les sessions actives
    // ════════════════════════════════════════════════════════════════════
    public function sessionsActives(Formation $formation)
    {
        $sessions = $formation->sessionsActives()->with('formateurs.user')->paginate(10);
        return view('formations.sessions', compact('formation', 'sessions'));
    }

    public function showPublic(Formation $formation)
{
    $formation->load('formateurs.user', 'sessionsActives');

    $sessionsInscrites = collect();
    if (auth()->check() && auth()->user()->apprenant) {
        $sessionsInscrites = auth()->user()->apprenant
                                   ->inscriptions()
                                   ->pluck('session_id');
    }

    return view('Front.sections.formation-detail', compact('formation', 'sessionsInscrites'));
}
}