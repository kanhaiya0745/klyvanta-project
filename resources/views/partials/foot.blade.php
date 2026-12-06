<a class="call" href="tel:{{ config('klyvanta.phone_digits') }}" aria-label="Call us">&#128222;</a>
<a class="wa" href="https://wa.me/{{ config('klyvanta.whatsapp') }}?text={{ rawurlencode('Hi Klyvanta, I need an AC / HVAC quote.') }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" title="Chat with us on WhatsApp">
 <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
</a>
<a class="top" href="#top" aria-label="Back to top">&#8593;</a>
@stack('scripts')
