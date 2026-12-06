@extends('layouts.app')
@section('title', "Projects | Klyvanta Solution Pvt Ltd")
@section('description', "Spaces and industries served by Klyvanta Solution.")
@section('content')
<section class="phero"><div class="wrap"><h1>Projects</h1><p>Homes, offices and industrial sites we have cooled and powered.</p></div></section>

<section id="projects" class="why">
 <div class="wrap">
  <h2 class="rv">Spaces we cool and power</h2>
  <p class="lead rv">We work across residential and commercial sites. Add your project photos and client names here later.</p>
  <div class="chips rv">
@foreach(config('klyvanta.industries') as $industry)<span>{{ $industry }}</span>@endforeach
</div>
 </div>
</section>

<section class="testi">
 <div class="wrap">
  <h2 class="rv">What clients say</h2>
  <p class="lead rv">Sample text. Replace with real reviews before publishing.</p>
  <div class="grid rv">
   <div class="quote"><p>"Placeholder review about on-time installation and neat work."</p><b>Client Name, City</b></div>
   <div class="quote"><p>"Placeholder review about quick service and friendly support."</p><b>Client Name, City</b></div>
   <div class="quote"><p>"Placeholder review about fair pricing and a system that works well."</p><b>Client Name, City</b></div>
  </div>
 </div>
</section>

<section class="cta"><div class="wrap rv"><h2>Ready to cool your space?</h2><p>Tell us about your requirement and get a free site survey and quote.</p><a class="btn" href="{{ route('contact') }}">Get a free quote</a></div></section>

@endsection
