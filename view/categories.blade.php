<?php 
    require 'partials/head.blade.php';
    require 'partials/nav.blade.php';
?>

<section id="categories" class="category-section">

  <h1>Categories</h1>

  <div class="category-grid">

    <div class="category-card">
        <p>Information Technology</p>
    </div>

    <div class="category-card">
        <p>Human Resources</p>
    </div>

    <div class="category-card">
        <p>Marketing & Advertising</p>
    </div>

    <div class="category-card">
        <p>Finance & Accounting</p>
    </div>

    <div class="category-card">
        <p>Engineering & Architecture</p>
    </div>

    <div class="category-card">
        <p>HealthCare & Medical</p>
    </div>

    <div class="category-card">
        <p>Logistics & Transportation</p>
    </div>

    <div class="category-card">
        <p>Hospitality & Tourism</p>
    </div>

    <div class="category-card">
        <p>Sales & Customer Service</p>
    </div>

  </div>
  
</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php
  require 'partials/script.blade.php';
?>