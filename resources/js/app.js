const el=id=>document.getElementById(id);
const year=el('yr'); if(year) year.textContent=new Date().getFullYear();
const menu=document.querySelector('.menu'); const links=el('links');
if(menu&&links){menu.addEventListener('click',()=>{const open=links.classList.toggle('open');menu.setAttribute('aria-expanded',String(open));}); links.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{links.classList.remove('open');menu.setAttribute('aria-expanded','false');}));}
const arc=el('arc'),dial=el('dial');
let hasLiveWeather=false;
if(dial&&arc){
 const C=2*Math.PI*46;
 dial.style.setProperty('--c',C);
 requestAnimationFrame(()=>setTimeout(()=>arc.style.strokeDashoffset=C*.12,200));
 const temp=dial.querySelector('[data-weather-temp]'),start=performance.now(),duration=3200;
 const tick=n=>{const p=Math.min((n-start)/duration,1);if(!hasLiveWeather)temp.textContent=Math.round(38-14*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(tick);};
 requestAnimationFrame(tick);
}

const weatherWidgets=[...document.querySelectorAll('[data-weather-widget]')];
if(weatherWidgets.length&&'geolocation' in navigator){
 navigator.geolocation.getCurrentPosition(async position=>{
  try{
   const endpoint=new URL(weatherWidgets[0].dataset.weatherUrl,window.location.href);
   endpoint.searchParams.set('lat',position.coords.latitude);
   endpoint.searchParams.set('lon',position.coords.longitude);
   const response=await fetch(endpoint,{headers:{Accept:'application/json'}});
   if(!response.ok)return;
   const weather=await response.json();
   if(!Number.isFinite(weather.temperature)||!weather.condition||!weather.location)return;
   hasLiveWeather=true;
   weatherWidgets.forEach(widget=>{
    const temp=widget.querySelector('[data-weather-temp]');
    const summary=widget.querySelector('[data-weather-summary]');
    const details=widget.querySelector('[data-weather-details]');
    if(temp)temp.textContent=widget.classList.contains('weather-mini')?`${weather.temperature}°`:weather.temperature;
    if(summary)summary.textContent=`${weather.condition} · ${weather.location}`;
    if(details){
     const metrics=[];
     if(Number.isFinite(weather.humidity))metrics.push(`Humidity ${weather.humidity}%`);
     if(Number.isFinite(weather.windSpeedKmh))metrics.push(`Wind ${weather.windSpeedKmh} km/h`);
     if(metrics.length){details.textContent=metrics.join(' · ');details.hidden=false;}
    }
    widget.hidden=false;
   });
  }catch{}
 },()=>{},{enableHighAccuracy:false,maximumAge:600000,timeout:7000});
}
if('IntersectionObserver' in window){const reveal=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('on');reveal.unobserve(e.target);}}),{threshold:.15});document.querySelectorAll('.rv').forEach(n=>reveal.observe(n));const counters=new IntersectionObserver(entries=>entries.forEach(e=>{if(!e.isIntersecting)return;const b=e.target,n=+b.dataset.n,s=b.dataset.s,st=performance.now();const tick=t=>{const p=Math.min((t-st)/1600,1);b.textContent=Math.round(n*p)+s;if(p<1)requestAnimationFrame(tick);};requestAnimationFrame(tick);counters.unobserve(b);}),{threshold:.5});document.querySelectorAll('[data-n]').forEach(n=>counters.observe(n));}

const contactForm = document.querySelector('.contact-form-card');

if (contactForm) {
    const contactFields = Array.from(
        contactForm.querySelectorAll('input[name], select[name], textarea[name]')
    ).filter(field => field.name !== 'website');

    const getValidationMessage = field => {
        if (field.validity.valueMissing) {
            const labels = {
                name: 'Please enter your full name.',
                phone: 'Please enter your phone number.',
                service: 'Please select a service.',
                message: 'Please enter your project details.',
            };

            return labels[field.name] || 'Please complete this field.';
        }

        if (field.validity.tooShort) {
            return 'Enter at least 7 characters for your phone number.';
        }

        if (field.validity.patternMismatch) {
            return 'Enter a valid phone number using digits, spaces, +, parentheses or hyphens.';
        }

        if (field.validity.tooLong) {
            return 'This field has reached its maximum length.';
        }

        return '';
    };

    const updateValidationMessage = (field, message) => {
        const feedback = document.getElementById(`${field.name}-client-error`);
        const describedBy = new Set(
            (field.getAttribute('aria-describedby') || '')
                .split(/\s+/)
                .filter(Boolean)
        );

        if (!feedback) {
            return;
        }

        feedback.textContent = message;
        feedback.hidden = message === '';
        field.setAttribute('aria-invalid', message === '' ? 'false' : 'true');

        if (message) {
            describedBy.add(feedback.id);
        } else {
            describedBy.delete(feedback.id);
        }

        if (describedBy.size > 0) {
            field.setAttribute('aria-describedby', Array.from(describedBy).join(' '));
        } else {
            field.removeAttribute('aria-describedby');
        }
    };

    const validateFieldAfterInteraction = field => {
        const serverError = field.parentElement.querySelector(
            '.field-error:not(.client-validation-error)'
        );
        const clientError = document.getElementById(`${field.name}-client-error`);
        const hasVisibleError = (serverError && !serverError.hidden)
            || (clientError && !clientError.hidden);

        if (serverError) {
            serverError.hidden = true;
        }

        if (field.validity.valid) {
            updateValidationMessage(field, '');
        } else if (hasVisibleError) {
            updateValidationMessage(field, getValidationMessage(field));
        }

        const errorSummary = contactForm.querySelector('.form-errors');

        if (errorSummary) {
            errorSummary.hidden = true;
        }
    };

    contactForm.addEventListener('invalid', event => {
        const field = event.target;

        if (!contactFields.includes(field)) {
            return;
        }

        const serverError = field.parentElement.querySelector(
            '.field-error:not(.client-validation-error)'
        );

        if (serverError) {
            serverError.hidden = true;
        }

        updateValidationMessage(field, getValidationMessage(field));
    }, true);

    contactForm.addEventListener('input', event => {
        if (contactFields.includes(event.target)) {
            validateFieldAfterInteraction(event.target);
        }
    });

    contactForm.addEventListener('change', event => {
        if (contactFields.includes(event.target)) {
            validateFieldAfterInteraction(event.target);
        }
    });
}