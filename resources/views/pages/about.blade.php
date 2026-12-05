@extends('layouts.app')
@section('title', "About Us | Klyvanta Solution Pvt Ltd")
@section('description', "Learn about Klyvanta Solution, our mission, approach and directors.")
@section('content')
<section class="phero"><div class="wrap"><h1>About Klyvanta</h1><p>Who we are, what we believe in and the people behind the work.</p></div></section>

<section class="about" id="about">
 <div class="wrap">
  <div class="rv">
   <h2>Comfort engineered by people who care about the details</h2>
   <p>Klyvanta Solution Pvt Ltd is a registered company (MCA approved) that provides air conditioning and electrical services for homes, offices, shops and industries.</p>
   <p>We started with a simple idea: a cooling system should be planned properly, installed neatly and supported long after the job is done. Our team studies your space, recommends the right capacity and brand, and takes care of everything from ducting and piping to wiring and commissioning.</p>
   <p><em>Innovating Today, Empowering Tomorrow.</em></p>
  </div>
  <div class="pillars rv">
   <div><h3>Our mission</h3><p>Deliver efficient, reliable and economical HVAC and electrical solutions with honest advice and clean workmanship.</p></div>
   <div><h3>Our approach</h3><p>Right-sized systems, certified technicians, transparent pricing and quick response when you need us.</p></div>
   <div><h3>Our promise</h3><p>We stand behind every installation with proper commissioning, warranty support and maintenance plans.</p></div>
  </div>
 </div>
</section>

<section id="team">
 <div class="wrap">
  <h2 class="rv">Meet our directors</h2>
  <p class="lead rv">The people leading Klyvanta Solution. Replace these placeholders with real details.</p>
  <div class="team rv">
   <div class="person"><div class="avatar">D1</div><h3>Director Name 1</h3><small>Managing Director</small><p>Short bio placeholder: experience, expertise and what they bring to the company.</p></div>
   <div class="person"><div class="avatar">D2</div><h3>Director Name 2</h3><small>Director, Operations</small><p>Short bio placeholder: experience, expertise and what they bring to the company.</p></div>
   <div class="person"><div class="avatar">D3</div><h3>Director Name 3</h3><small>Director, Projects</small><p>Short bio placeholder: experience, expertise and what they bring to the company.</p></div>
  </div>
 </div>
</section>

<section class="cta"><div class="wrap rv"><h2>Ready to cool your space?</h2><p>Tell us about your requirement and get a free site survey and quote.</p><a class="btn" href="{{ route('contact') }}">Get a free quote</a></div></section>

@endsection