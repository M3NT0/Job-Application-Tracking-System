<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>


<section class="admin-panel-container">

    <div class="admin-panel-card">

        <div class="applicants-icon">
            <i class="fa-solid fa-circle-user"></i>
        </div>

        <div class="applicants-link">
            <a href="<?= baseUrl() ?>/admin/applicants">List of Applied Applicants</a>
        </div>

    </div>

    <div class="admin-panel-card">

        <div class="applications-icon">
            <i class="fa-solid fa-suitcase"></i>
        </div>

        <div class="applications-link">
            <a href="<?= baseUrl() ?>/admin/applications">List of Total Applications</a>
        </div>

    </div>

    <div class="admin-panel-card">
        <div class="erd-icon">
            <i class="fa-solid fa-database"></i>
        </div>

        <div class="erd-link">
            <a href="<?= baseUrl() ?>/admin/erd">Entity Relationship Diagram</a>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="job-posting-icon">
            <i class="fa-solid fa-envelopes-bulk"></i>
        </div>

        <div class="job-posting-link">
            <a href="<?= baseUrl() ?>/set-add-type?type=jobpost">Job Posting Form</a>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="out-posting-icon">
            <i class="fa-solid fa-sign-out-alt"></i>
        </div>

        <div class="out-posting-link">
            <a href="<?= baseUrl() ?>/admin/logout">Logout</a>
        </div>
    </div>

</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>