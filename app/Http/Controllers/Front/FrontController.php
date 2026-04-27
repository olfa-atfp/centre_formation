<?php

namespace App\Http\Controllers\Front;
use App\Models\Formation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontController extends Controller
{
   public function index()
    {
        return view ('Front.pages.index');
    }
     public function about()
    {
        return view ('Front.pages.about');
    }
     
     public function contact()
    {
        return view ('Front.pages.contact');
    }
     public function team()
    {
        return view ('Front.pages.team');
    }
     public function testimonial()
    {
        return view ('Front.pages.testimonial');
    }  

    public function course()
{
    $formations = \App\Models\Formation::with('sessionsActives')->paginate(12);

    // Sessions où l'apprenant connecté est inscrit
    $sessionsInscrites = collect();
    if (auth()->check() && auth()->user()->apprenant) {
        $sessionsInscrites = auth()->user()->apprenant
            ->inscriptions()
            ->pluck('session_id');
    }

    return view('Front.pages.courses', compact('formations', 'sessionsInscrites'));
}
}
