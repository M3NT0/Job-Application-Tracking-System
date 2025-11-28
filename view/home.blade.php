<?php 
    require 'partials/head.blade.php';
    require 'partials/nav.blade.php';
?>

<section id="home">

  <div class="home-container">
    <h1><i>Welcome to JATS!</i></h1>
    <h2>Job Application Tracking System</h2>
    <p>
        We give an equal job opportunity for everyone,
        who want to start a new career.
    </p>
    <a href="<?= baseUrl() ?>/jobs" id="btn-home">Get Started</a>
  </div>

</section>

<section class="developers-section">

  <h2>Developers</h2>

  <div class="developer-grid">
    <div class="developer-card">
      <img src="assets/dev/john.png" alt="Bocar, John Carlo" class="dev-img">
      <h3>Bocar, John Carlo</h3>
      <div class="social-icons">
        <a href="#"><img src="assets/icons/facebook.png" alt="facebook icon" class="img-social-icons"></a>
        <a href="#"><img src="assets/icons/instagram.png" alt="instagram icon" class="img-social-icons"></a>
        <a href="#"><img src="assets/icons/linkedin.png" alt="linkedin icon" class="img-social-icons"></a>
      </div>
    </div>

    <div class="developer-card">
      <img src="assets/dev/ralph.png" alt="Novillos, Ralph Allen" class="dev-img">
      <h3>Novillos, Ralph Allen</h3>
      <div class="social-icons">
        <a href="#"><img src="assets/icons/facebook.png" alt="facebook icon" class="img-social-icons" ></a>
        <a href="#"><img src="assets/icons/instagram.png" alt="instagram icon" class="img-social-icons"></a>
        <a href="#"><img src="assets/icons/linkedin.png" alt="linkedin icon" class="img-social-icons"></a>
      </div>
    </div>

    <div class="developer-card">
      <img src="assets/dev/lenard.png" alt="Reyes, Vhon Lenard" class="dev-img">
      <h3>Reyes, Vhon Lenard</h3>
      <div class="social-icons">
        <a href="#"><img src="assets/icons/facebook.png" alt="facebook icon" class="img-social-icons"></a>
        <a href="#"><img src="assets/icons/instagram.png" alt="instagram icon" class="img-social-icons"></a>
        <a href="#"><img src="assets/icons/linkedin.png" alt="linkedin icon" class="img-social-icons"></a>
      </div>
    </div>
  </div>
</section>

<section class="contact-section">

  <div class="contact-info">
    
    <h2>Contact Information</h2>

    <ul>
      <li>
        <p><strong>Email</strong>: JATS@gmail.com</p>
      </li>
      <li>
        <p><strong>Phone</strong>: 096654231124</p>
      </li>
      <li>
        <p><strong>Address</strong>: Calamba City, Laguna, Philippines</p>
      </li>
    </ul>

    <div class="social-icons">
      <a href="#"><img src="assets/icons/facebook.png" alt="facebook icon" class="img-social-icons"></a>
      <a href="#"><img src="assets/icons/instagram.png" alt="instagram icon" class="img-social-icons"></a>
      <a href="#"><img src="assets/icons/x.png" alt="x icon" class="img-social-icons"></a>
    </div>

  </div>

  <div class="contact-image">
    <img src="assets/images/contact.png" alt="contact us image">
  </div>

</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php
  require 'partials/footer.blade.php';
  require 'partials/script.blade.php';
?>