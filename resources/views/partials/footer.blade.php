<footer>
 <div class="wrap">
  <div class="fg">
   <div>
    <img src="{{ asset('images/logo.png') }}" alt="{{ config('klyvanta.company') }}">
    <p>{{ config('klyvanta.company') }} designs, supplies, installs and maintains air conditioning and electrical systems for homes, offices and industries. Our team focuses on right-sized systems, neat workmanship and dependable after-sales support.</p>
    <div class="soc">
     <a href="{{ config('klyvanta.social.facebook') }}" aria-label="Facebook">f</a><a href="{{ config('klyvanta.social.pinterest') }}" aria-label="Pinterest">P</a><a href="{{ config('klyvanta.social.instagram') }}" aria-label="Instagram">ig</a><a href="{{ config('klyvanta.social.linkedin') }}" aria-label="LinkedIn">in</a>
    </div>
   </div>
   <div>
    <h4>Links</h4>
    <ul>
     <li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('about') }}">About Us</a></li><li><a href="{{ route('services') }}">Services</a></li><li><a href="{{ route('strength') }}">Process</a></li><li><a href="{{ route('about') }}#team">Directors</a></li><li><a href="{{ route('projects') }}">Projects</a></li><li><a href="{{ route('services') }}#faq">FAQ</a></li><li><a href="{{ route('contact') }}">Contact</a></li><li><a href="{{ route('careers') }}"> Careers</a></li>
    </ul>
   </div>
   <div>
    <h4>Services</h4>
    <ul>
     <li><a href="{{ route('services') }}">Design, Supply &amp; Installation of Residential and Commercial AC</a></li>
     <li><a href="{{ route('services') }}">VRV/VRF Air Conditioning Services</a></li>
     <li><a href="{{ route('services') }}">Ductable &amp; Split AC Installation</a></li>
     <li><a href="{{ route('services') }}">Chiller Installation &amp; Plant Rooms</a></li>
     <li><a href="{{ route('services') }}">Basement &amp; Kitchen Ventilation Systems</a></li>
     <li><a href="{{ route('services') }}">Cold Storage &amp; Deep Freezer Systems</a></li>
     <li><a href="{{ route('services') }}">Electrical Work &amp; Wiring</a></li>
     <li><a href="{{ route('services') }}">After-Sales HVAC Maintenance &amp; Support</a></li>
    </ul>
   </div>
   <div>
    <h4>AMC &amp; CAMC</h4>
    <ul>
     <li><a href="{{ route('services') }}">Annual Maintenance Contract (AMC)</a></li>
     <li><a href="{{ route('services') }}">Comprehensive AMC (CAMC)</a></li>
     <li><a href="{{ route('services') }}">Split/Cassette/Tower AC AMC</a></li>
     <li><a href="{{ route('services') }}">Ductable AC AMC</a></li>
     <li><a href="{{ route('services') }}">VRV/VRF AMC</a></li>
     <li><a href="{{ route('services') }}">Chiller AMC</a></li>
    </ul>
   </div>
   <div>
    <h4>Contact Info</h4>
    <ul class="ci">
     <li><b>Address</b>{{ config('klyvanta.address') }}</li>
     <li>
      <b>Phone</b>
      <a href="tel:{{ config('klyvanta.phone_digits') }}">{{ config('klyvanta.phone') }}</a>
      @foreach(config('klyvanta.additional_phones') as $phone)
       <br><a href="tel:{{ $phone['digits'] }}">{{ $phone['number'] }}</a>
      @endforeach
     </li>
     <li><b>Email</b><a href="mailto:{{ config('klyvanta.email') }}">{{ config('klyvanta.email') }}</a></li>
    </ul>
   </div>
  </div>
  <div class="copy">&copy; <span id="yr"></span> {{ config('klyvanta.company') }}. All Rights Reserved.</div>
 </div>
</footer>
