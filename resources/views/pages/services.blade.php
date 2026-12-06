@extends('layouts.app')
@section('title', "Services | Klyvanta Solution Pvt Ltd")
@section('description', "Split, ductable, VRF, chiller, ventilation, cold storage, electrical work and AMC services.")
@section('content')
<section class="phero"><div class="wrap"><h1>Our Services</h1><p>Complete air conditioning and electrical solutions for homes, offices and industries.</p></div></section>

<section class="services" id="services">
 <div class="wrap">
  <h2 class="rv">One partner for every cooling need</h2>
  <p class="lead rv">Residential, commercial and industrial. Tell us your space and budget and we will recommend the right system.</p>
  <div class="grid">
@foreach (config('klyvanta.services') as $item)
<div class="card rv"><i>{{ $item[0] }}</i><h3>{{ $item[1] }}</h3><p>{{ $item[2] }}</p></div>
@endforeach
</div>
 </div>
</section>

<section id="faq">
 <div class="wrap" style="max-width:800px">
  <h2 class="rv">Common questions</h2>
  <details><summary>How do I choose the right AC capacity?</summary><p>It depends on room size, sun exposure, occupancy and equipment. We do a site survey and recommend the capacity that cools well without wasting power.</p></details>
  <details><summary>Do you offer annual maintenance contracts (AMC)?</summary><p>Yes. We offer AMC and comprehensive AMC plans for split, ductable, VRF and chiller systems.</p></details>
  <details><summary>Can you handle the electrical work too?</summary><p>Yes. We do wiring, panels, power points and load planning, so one team manages the whole job.</p></details>
  <details><summary>How soon can you start after I approve the quote?</summary><p>Timelines depend on the project size. We share a clear schedule in the quote. (Edit this answer to match your actual process.)</p></details>
 </div>
</section>

<section class="cta"><div class="wrap rv"><h2>Ready to cool your space?</h2><p>Tell us about your requirement and get a free site survey and quote.</p><a class="btn" href="{{ route('contact') }}">Get a free quote</a></div></section>

@endsection
