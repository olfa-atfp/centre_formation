@extends('Front.layout.layout')
@section('title','Courses')
@section('content')
@include('Front.sections.course', ['formations' => $formations])
  
@endsection