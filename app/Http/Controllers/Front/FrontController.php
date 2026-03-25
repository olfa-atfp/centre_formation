<?php

namespace App\Http\Controllers\Front;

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
     public function course()
    {
        return view('Front.pages.courses');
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
}
