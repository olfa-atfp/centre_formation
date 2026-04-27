@extends('Front.layout.layout')
@section('title', 'Accueil')
@section('content')

    {{-- Carousel pleine hauteur, navbar transparente par dessus --}}
    @include('Front.sections.carousel')

    {{-- Sections avec fond blanc --}}
    <div class="section-wrapper">
        @include('Front.sections.team')
    </div>
 @include('Front.sections.about')
  @include('Front.sections.testimonial')
   @include('Front.sections.contact')
@endsection