@extends('layouts.app')
@section('title', "Contact Us | Klyvanta Solution Pvt Ltd")
@section('description', "Get a free quote or site survey from Klyvanta Solution.")
@section('content')
<section class="phero"><div class="wrap"><h1>Contact Us</h1><p>Share your requirement and our team will get back to you.</p></div></section>

<section class="contact" id="contact">
 <div class="wrap">
  <div class="rv">
   <h2>Get your free quote</h2>
   <p class="lead">Share a few details and we will get back to you.</p>
   <ul class="info">
    <li><b>Phone</b><a href="tel:{{ config('site.phone_digits') }}">{{ config('site.phone') }}</a></li>
    <li><b>Email</b><a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
    <li><b>Address</b>{{ config('site.address') }}</li>
    <li><b>Working hours</b>{{ config('site.working_hours') }}</li>
   </ul>
  </div>
  <form action="{{ route('contact.store') }}" method="POST" class="rv">
   @csrf
   <div class="form-trap d-none" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
   @if(session('success'))<p role="status" class="form-success">{{ session('success') }}</p>@endif
   @if($errors->any())<div role="alert" class="form-errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
   <div class="row"><input name="name" value="{{ old('name') }}" placeholder="Your name" required aria-label="Your name"><input name="phone" value="{{ old('phone') }}" type="tel" placeholder="Phone number" required aria-label="Phone number"></div>
   <select name="service" aria-label="Service needed"><option>Split / window AC</option><option>Ductable AC</option><option>VRF / VRV system</option><option>Chiller</option><option>Electrical work</option><option>AMC / maintenance</option><option>Other</option></select>
   <textarea name="message" placeholder="Tell us about your space or requirement" aria-label="Requirement">{{ old('message') }}</textarea>
   <button class="btn" type="submit">Send enquiry</button>
   <p class="note">We will use these details to respond to your enquiry.</p>
  </form>
 </div>
</section>

@endsection