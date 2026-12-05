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
  <p class="lead rv">Meet the team guiding our technical work, business operations and day-to-day coordination.</p>
  <div class="team rv">
   <article class="person">
    <img class="director-avatar" src="{{ asset('images/directors/ram-janm-sahu.jpeg') }}" alt="Ram Janm Sahu" loading="lazy">
    <h3>Ram Janm Sahu</h3><small>Founder &amp; CEO</small>
    <p class="director-qualification"><strong>Diploma in Electrical Engineering</strong></p>
    <p>Specializes in VRF systems, chiller plants and complete air conditioning solutions. He leads technical direction and project delivery across government, private-sector and GeM work.</p>
   </article>
   <article class="person">
    <img class="director-avatar" src="{{ asset('images/directors/ashok-kumar-sahu.jpeg') }}" alt="Ashok Kumar Sahu" loading="lazy">
    <h3>Ashok Kumar</h3><small>Managing Director</small>
    <p class="director-qualification"><strong>B.A. LL.B., MBA in Finance</strong></p>
    <p>Provides strategic oversight of finance, GST, ITR, TDS, accounts and compliance, ensuring sound governance and transparent operations. Routine accounting and tax filings are handled by the authorised accounts team or tax professional.</p>
   </article>
   <article class="person">
    <img class="director-avatar" src="{{ asset('images/directors/krishna-kanhaiya.jpeg') }}" alt="Krishna Kanhaiya" loading="lazy">
    <h3>Krishna Kanhaiya</h3><small>Executive Director</small>
    <p class="director-qualification"><strong>MCA</strong></p>
    <p>With 3+ years at RJ Refrigeration &amp; Air Conditioning, Krishna manages administration, documentation, records and internal coordination to keep daily operations running smoothly.</p>
   </article>
  </div>
 </div>
</section>

<section class="cta"><div class="wrap rv"><h2>Ready to cool your space?</h2><p>Tell us about your requirement and get a free site survey and quote.</p><a class="btn" href="{{ route('contact') }}">Get a free quote</a></div></section>

@endsection
