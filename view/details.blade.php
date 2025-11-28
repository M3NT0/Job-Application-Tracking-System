<?php 
    require 'partials/head.blade.php';
    require 'partials/nav.blade.php';
?>

<section class="details">

    <div class="details-container">

        <div class="details-info">

            <h2>Details</h2>

            <?php if($job_details && count($job_details) > 0): ?>
                <?php foreach($job_details as $job_detail): ?>
                    <ul class="details-first-list">
                        <li><strong>Job Title</strong>: <?= htmlspecialchars($job_detail['jobTitle']) ?> </li>
                        <li><strong>Company Name</strong>: <?= htmlspecialchars($job_detail['company']) ?> </li>
                        <li><strong>Category</strong>: <?= htmlspecialchars($job_detail['category']) ?> </li>
                        <li><strong>Description</strong>: <p class="description-paragraph"><?= htmlspecialchars($job_detail['description']) ?></p></li>
                    </ul>

                    <ul class="details-second-list">
                        <li><strong>Posted on</strong>: <?= htmlspecialchars($job_detail['datePosted']) ?></li>
                        <li><strong>Total of Applicants</strong>: <?= htmlspecialchars($job_detail['Number_of_Applicant']) ?></li>
                    </ul>

                    <div class="details-button">
                        <a href="<?= baseUrl() ?>/apply-now">Apply Now</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <ul>
                    <li>No job details found</li>
                </ul>
            <?php endif; ?>
        </div>
        
    </div>
    
</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php
  require 'partials/script.blade.php';
?>