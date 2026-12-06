@extends('layouts.app')
@section('title', 'Contact Us | Klyvanta Solution Pvt Ltd')
@section('description', 'Get a free quote or site survey from Klyvanta Solution.')
@section('content')
    <section class="phero">
        <div class="wrap">
            <h1>Contact Us</h1>
            <p>Share your requirement and our team will get back to you.</p>
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="wrap">
            <div class="contact-info rv">
                <h2>Get your free quote</h2>
                <p class="lead">Share a few details and we will get back to you.</p>
                <ul class="info">
                    <li>
                        <b>Phone</b>
                        <a href="tel:{{ config('klyvanta.phone_digits') }}">{{ config('klyvanta.phone') }}</a>
                    </li>
                    <li>
                        <b>Email</b>
                        <a href="mailto:{{ config('klyvanta.email') }}">{{ config('klyvanta.email') }}</a>
                    </li>
                    <li>
                        <b>Address</b>
                        {{ config('klyvanta.address') }}
                    </li>
                    <li>
                        <b>Working hours</b>
                        {{ config('klyvanta.working_hours') }}
                    </li>
                </ul>
            </div>

            <form action="{{ route('contact.store') }}" method="POST" class="rv contact-form-card">
                @csrf
                <div class="form-trap d-none" aria-hidden="true">
                    <label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="contact-form-heading">
                    <span class="contact-form-eyebrow">HVAC &amp; Air Conditioning Solutions</span>
                    <h2>Let's Discuss Your Requirements</h2>
                    <p>Tell us a little about your project. Our team will get back to you with the right next steps.</p>
                </div>

                @if (session('success'))
                    <p role="status" class="form-success">{{ session('success') }}</p>
                @endif

                @if ($errors->any())
                    <div role="alert" class="form-errors">Please correct the highlighted fields and try again.</div>
                @endif

                @php
                    $services = config('klyvanta.contact_services');
                @endphp

                <div class="row">
                    <div class="field">
                        <label for="name">Full Name</label>
                        <input id="name" name="name" value="{{ old('name') }}" placeholder="Your name"
                            autocomplete="name" required maxlength="120"
                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                            @if ($errors->has('name')) aria-describedby="name-error" @endif>
                        <p class="field-error client-validation-error" id="name-client-error" hidden></p>
                        @error('name')
                            <p class="field-error" id="name-error">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="field">
                        <label for="phone">Phone Number</label>

                        <input id="phone" name="phone" value="{{ old('phone') }}" type="tel"
                            placeholder="+91 9876543210" autocomplete="tel" required minlength="10" maxlength="16"
                            pattern="(?:\+91[\s-]?)?[6-9][0-9]{9}"
                            title="Enter a valid Indian mobile number (10 digits starting with 6-9, optionally with +91)."
                            aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                            @if ($errors->has('phone')) aria-describedby="phone-hint phone-error"
        @else
            aria-describedby="phone-hint" @endif>

                        <p class="field-error client-validation-error" id="phone-client-error" hidden></p>

                        @error('phone')
                            <p class="field-error" id="phone-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="field">
                    <label for="service">Service Required</label>
                    <select id="service" name="service" required
                        aria-invalid="{{ $errors->has('service') ? 'true' : 'false' }}"
                        @if ($errors->has('service')) aria-describedby="service-error" @endif>
                        <option value="" disabled @selected(old('service') === null)>Select a service</option>
                        @foreach ($services as $service)
                            <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                        @endforeach
                    </select>
                    <p class="field-error client-validation-error" id="service-client-error" hidden></p>
                    @error('service')
                        <p class="field-error" id="service-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="message">Project Details / Message</label>
                    <textarea id="message" name="message" placeholder="Tell us about your project" required maxlength="3000"
                        aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                        @if ($errors->has('message')) aria-describedby="message-error" @endif>{{ old('message') }}</textarea>
                    <p class="field-error client-validation-error" id="message-client-error" hidden></p>
                    @error('message')
                        <p class="field-error" id="message-error">{{ $message }}</p>
                    @enderror
                </div>

                <button class="btn" type="submit">Send Enquiry</button>
                <p class="note">Your details are only used to respond to this enquiry.</p>
            </form>
        </div>
    </section>
@endsection
