<?php 
    require 'partials/head.blade.php';
    require 'partials/nav.blade.php';
?>

<section id="companies" class="company-section">

  <h1>Companies</h1>

  <div class="company-grid">

    <div class="company-card">
      <p>TechNova Solutions</p>
      <img 
        src="assets/images/technova.png" 
        class="img-companies" 
        alt="TechNova Solutions Image"
      />
    </div>

    <div class="company-card">
      <p>GlobalPeople</p>
      <img 
        src="assets/images/globalpeople.png" 
        class="img-companies" 
        alt="GlobalPeople Image"
      />
    </div>

    <div class="company-card">
      <p>MetroBuild Constructor</p>
      <img 
        src="assets/images/metrobuild.png" 
        class="img-companies" 
        alt="MetroBuild Constructor Image"
      />
    </div>

    <div class="company-card">
      <p>HealthCare Plus PH</p>
      <img 
        src="assets/images/healthcare.png" 
        class="img-companies" 
        alt="HealthCare Plus PH Image"
      />
    </div>

    <div class="company-card">
      <p>FastLane Logistics</p>
      <img 
        src="assets/images/fastlane.png" 
        class="img-companies" 
        alt="FastLane Logistics Image"
      />
    </div>

    <div class="company-card">
      <p>OceanWave Resorts</p>
      <img 
        src="assets/images/oceanwave.png" 
        class="img-companies" 
        alt="OceanWave Resorts Image"
      />
    </div>

    <div class="company-card">
      <p>PrimeFinance Group</p>
      <img 
        src="assets/images/primefinance.png" 
        class="img-companies" 
        alt="PrimeFinance Group Image"
      />
    </div>

    <div class="company-card">
      <p>UrbanWorks Creative Studio</p>
      <img 
        src="assets/images/urbanworks.png" 
        class="img-companies" 
        alt="UrbanWorks Creative Studio Image"
      />
    </div>

  </div>
  
</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php
  require 'partials/script.blade.php';
?>