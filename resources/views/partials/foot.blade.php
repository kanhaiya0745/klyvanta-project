<a class="call" href="tel:{{ config('site.phone_digits') }}" aria-label="Call us">&#128222;</a>
<a class="wa" href="https://wa.me/{{ config('site.whatsapp') }}?text={{ rawurlencode('Hi Klyvanta, I need an AC / HVAC quote.') }}" target="_blank" rel="noopener">WhatsApp us</a>
<a class="top" href="#top" aria-label="Back to top">&#8593;</a>
@stack('scripts')