@extends('layouts.app')
@section('title', 'Klyvanta Solution Pvt Ltd | Complete AC & HVAC Solutions')
@section('description', 'Design, supply, installation and maintenance of split, ductable, VRF and chiller AC systems,
    plus electrical work.')
@section('content')
    <section class="hero" id="home">
        <svg class="air" viewBox="0 0 1200 700" preserveAspectRatio="none" aria-hidden="true">
            <path d="M-50 140 C250 60 450 260 760 170 S1100 120 1260 200" />
            <path d="M-50 300 C200 380 480 180 800 320 S1100 400 1260 330" />
            <path d="M-50 480 C300 420 520 600 820 500 S1100 440 1260 540" />
            <path d="M-50 620 C260 560 560 680 860 600 S1120 560 1260 640" />
        </svg>
        <div class="wrap">
            <div>
                <h1>Complete cooling solutions, designed and installed right.</h1>
                <p>From a single split AC to VRF and chiller plants, Klyvanta Solution handles design, supply, installation,
                    electrical work and after-sales service under one roof.</p>
                <div class="btns"><a class="btn" href="{{ route('contact') }}">Get a free quote</a><a class="btn ghost"
                        href="{{ route('services') }}">See our services</a></div>
            </div>
            <div class="dial" id="dial" data-weather-widget data-weather-url="{{ route('weather.current') }}">
                <svg viewBox="0 0 100 100">
                    <circle class="t" cx="50" cy="50" r="46" />
                    <circle class="p" id="arc" cx="50" cy="50" r="46" />
                </svg>
                <div>
                    <b><span class="weather-temp" data-weather-temp id="temp"
                            style="color:#fff;font-size:inherit">38</span>&deg;</b>
                    <span class="weather-summary" data-weather-summary id="weather-summary">Cooling to a comfortable
                        24&deg;C</span>
                    <span class="weather-details" data-weather-details id="weather-details" hidden></span>
                </div>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <div class="wrap">
            <div class="rv">
                <h2>Comfort engineered by people who care about the details</h2>
                <p>Klyvanta Solution Pvt Ltd is a registered company (MCA approved) that provides air conditioning and
                    electrical services for homes, offices, shops and industries.</p>
                <p><a class="btn" href="{{ route('about') }}">More about us</a></p>
            </div>
            <div class="pillars rv">
                <div>
                    <h3>Our mission</h3>
                    <p>Deliver efficient, reliable and economical HVAC and electrical solutions with honest advice and clean
                        workmanship.</p>
                </div>
                <div>
                    <h3>Our approach</h3>
                    <p>Right-sized systems, certified technicians, transparent pricing and quick response when you need us.
                    </p>
                </div>
                <div>
                    <h3>Our promise</h3>
                    <p>We stand behind every installation with proper commissioning, warranty support and maintenance plans.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="services" id="services">
        <div class="wrap">
            <h2 class="rv">One partner for every cooling need</h2>
            <p class="lead rv">Residential, commercial and industrial. Tell us your space and budget and we will recommend
                the right system.</p>
            <div class="grid">
                @foreach (array_slice(config('klyvanta.services'), 0, 6) as $item)
                    <div class="card rv"><i>{{ $item[0] }}</i>
                        <h3>{{ $item[1] }}</h3>
                        <p>{{ $item[2] }}</p>
                    </div>
                @endforeach
            </div>
            <p style="margin-top:30px"><a class="btn" href="{{ route('services') }}">View all services</a></p>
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

    <section class="testi">
        <div class="wrap">
            <h2 class="rv">What clients say</h2>
            <p class="lead rv">Hear from clients about their experience with Klyvanta Solution.</p>
            <div class="grid rv">
                <article class="quote">
                    <div class="testimonial-author"><img src="{{ asset('images/testimonials/customer-delhi.png') }}"
                            alt="" loading="lazy">
                        <div><b>Mohan Rathore</b><span>New Delhi</span></div>
                    </div>
                    <p class="testimonial-text">“Professional HVAC service, strong coordination and responsive support from
                        a technically knowledgeable team.”</p>
                </article>
                <article class="quote">
                    <div class="testimonial-author"><img src="{{ asset('images/testimonials/customer-faridabad.png') }}"
                            alt="" loading="lazy">
                        <div><b>Priya Mehta</b><span>Faridabad, Haryana</span></div>
                    </div>
                    <p class="testimonial-text">“A helpful, responsive team that delivered quality installation and
                        commendable customer support.”</p>
                </article>
                <article class="quote">
                    <div class="testimonial-author"><img src="{{ asset('images/testimonials/customer-noida.png') }}"
                            alt="" loading="lazy">
                        <div><b>Rameshwar Mali</b><span>Noida, Uttar Pradesh</span></div>
                    </div>
                    <p class="testimonial-text">“Reliable HVAC service, clear communication and support throughout the
                        process.”</p>
                </article>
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
