@extends('layouts.app')
@section('title', 'Our Strength | Klyvanta Solution Pvt Ltd')
@section('description', 'Our team, process and standards behind every Klyvanta project.')
@section('content')
    <section class="phero">
        <div class="wrap">
            <h1>Our Strength</h1>
            <p>The people, process and standards that back every project.</p>
        </div>
    </section>

    <section class="stats">
        <div class="wrap">
            <div><b data-n="500" data-s="+">0</b><span>Projects completed </span></div>
            <div><b data-n="50" data-s="+">0</b><span>Skilled technicians </span></div>
            <div><b data-n="10" data-s="+">0</b><span>Years of experience </span></div>
            <div><b data-n="100" data-s="%">0</b><span>Service support </span></div>
        </div>
    </section>

    <section class="why">
        <div class="wrap">
            <h2 class="rv">Why choose Klyvanta</h2>
            <p class="lead rv">What you can expect when you work with us.</p>
            <div class="grid">
                @foreach (config('klyvanta.why') as $item)
                    <div class="card rv">
                        <h3>{{ $item[0] }}</h3>
                        <p>{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="process">
        <div class="wrap">
            <h2 class="rv">How we work</h2>
            <p class="lead rv">A simple, transparent process from first call to long-term support.</p>
            <div class="steps rv">
                <div class="step">
                    <h3>Site survey</h3>
                    <p>We visit, measure and understand your load, layout and budget.</p>
                </div>
                <div class="step">
                    <h3>Design and quote</h3>
                    <p>You receive a clear proposal with the right equipment and pricing.</p>
                </div>
                <div class="step">
                    <h3>Installation</h3>
                    <p>Our team installs, wires and tests with minimal disruption.</p>
                </div>
                <div class="step">
                    <h3>Support and AMC</h3>
                    <p>Regular servicing and quick repairs keep your system efficient.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="wrap rv">
            <h2>Ready to cool your space?</h2>
            <p>Tell us about your requirement and get a free site survey and quote.</p><a class="btn"
                href="{{ route('contact') }}">Get a free quote</a>
        </div>
    </section>

@endsection
