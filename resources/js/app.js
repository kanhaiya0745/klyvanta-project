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
