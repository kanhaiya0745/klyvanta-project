@extends('layouts.app')
@section('title', 'Our Projects | Klyvanta Solution Pvt Ltd')
@section('description', 'Explore Klyvanta Solution projects and capabilities across government, institutional and private sectors.')
@section('content')
<section class="phero projects-hero">
 <div class="wrap">
  <span class="projects-eyebrow">Our Projects</span>
  <h1>Delivering Reliable Solutions Across Government &amp; Private Sectors</h1>
  <p>Klyvanta Solution Private Limited delivers dependable HVAC, air-conditioning, ventilation and electrical solutions across diverse project environments. We focus on quality execution, technical reliability and customer satisfaction.</p>
 </div>
</section>

<section class="projects-overview" id="projects">
 <div class="wrap projects-overview-grid">
  <div class="projects-copy rv">
   <span class="projects-eyebrow">Built around your requirements</span>
   <h2>Building Solutions. Creating Lasting Value.</h2>
   <p>At Klyvanta Solution Private Limited, we bring together technical expertise, project coordination and a commitment to quality to serve a wide range of infrastructure and engineering requirements.</p>
   <p>Our business activities include government contracting, MES-related works, participation in the Government e-Marketplace (GeM) and private-sector projects.</p>
   <p>We aim to deliver efficient, practical and reliable solutions tailored to the specific requirements of every project.</p>
  </div>

  <div class="project-image-placeholder rv" role="img" aria-label="Decorative placeholder for a future Klyvanta project photograph">
   <div class="project-placeholder-grid" aria-hidden="true"></div>
   <div class="project-placeholder-building" aria-hidden="true">
    <i class="fa-solid fa-building"></i>
   </div>
   <span class="project-placeholder-caption">Project image placeholder</span>
   <span class="project-placeholder-tag">HVAC / Ventilation / Electrical</span>
  </div>
 </div>
</section>

<section class="project-sectors">
 <div class="wrap">
  <div class="project-section-heading rv">
   <span class="projects-eyebrow">Government &amp; Institutional Sector</span>
   <h2>Five Areas of Work</h2>
   <p class="lead">We undertake government contracting and institutional work opportunities, including MES-related projects and procurement through the Government e-Marketplace (GeM). Our focus is on understanding specifications, maintaining quality standards, coordinating execution and meeting contractual requirements.</p>
  </div>

  <div class="project-sector-grid">
   <article class="project-sector-card rv">
    <span class="project-sector-icon"><i class="fa-solid fa-landmark" aria-hidden="true"></i></span>
    <h3>Government Department Projects</h3>
    <p>Government contracting opportunities delivered with attention to project specifications, quality standards and contractual requirements.</p>
   </article>
   <article class="project-sector-card rv">
    <span class="project-sector-icon"><i class="fa-solid fa-helmet-safety" aria-hidden="true"></i></span>
    <h3>MES-Related Contract Works</h3>
    <p>MES-related work opportunities coordinated around defined project requirements and execution standards.</p>
   </article>
   <article class="project-sector-card rv">
    <span class="project-sector-icon"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i></span>
    <h3>GeM Procurement &amp; Supply</h3>
    <p>Participation in Government e-Marketplace procurement and supply activities in line with listed requirements.</p>
   </article>
   <article class="project-sector-card rv">
    <span class="project-sector-icon"><i class="fa-solid fa-school" aria-hidden="true"></i></span>
    <h3>Institutional Infrastructure</h3>
    <p>Infrastructure and engineering work tailored to the needs of institutional project environments.</p>
   </article>
   <article class="project-sector-card rv">
    <span class="project-sector-icon"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
    <h3>HVAC &amp; Electrical Works</h3>
    <p>Air-conditioning, ventilation and electrical solutions planned to meet the practical needs of each project.</p>
   </article>
  </div>
 </div>
</section>

<section class="cta">
 <div class="wrap rv">
  <h2>Planning a project?</h2>
  <p>Tell us about your requirements and our team will help you explore the right solution.</p>
  <a class="btn" href="{{ route('contact') }}">Discuss your project</a>
 </div>
</section>
@endsection
