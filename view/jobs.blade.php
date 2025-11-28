<?php 
    require 'partials/head.blade.php';
    require 'partials/nav.blade.php';
?>

<section id="jobs">

    <h2>List of Jobs</h2>

    <div class="jobs-container">
        <?php if ($list_of_jobs && count($list_of_jobs) > 0):?>
            <?php foreach ($list_of_jobs as $list_of_job): ?>
                <ul>
                    <li><strong>Job Title</strong>: <?= htmlspecialchars($list_of_job['jobTitle']) ?> </li>
                    <li><strong>Company</strong>: <?= htmlspecialchars($list_of_job['company'])?> </li>
                    <li><strong>Category</strong>: <?= htmlspecialchars($list_of_job['category'])?> </li>
                    <li><strong>Date Posted</strong>: <?= htmlspecialchars($list_of_job['datePosted'])?> </li>
                </ul>
                <a href="<?= baseUrl() ?>/details?id=<?= htmlspecialchars($list_of_job['job_id'])?>" class="view-details">View Details</a>
                <hr>
            <?php endforeach; ?>
        <?php else: ?>
            <ul>
                <li>No list of jobs found</li>
            </ul>
        <?php endif; ?> 
    </div>

</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php
  require 'partials/script.blade.php';
?>