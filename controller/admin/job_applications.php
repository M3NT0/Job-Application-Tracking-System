<?php
    session_start_now();

    $db = new Database();
    $connection = $db->getConnection();

    require __DIR__ . '/../../config/path.php';

    // Check if the session role is already been set and equal to the $role value
    requiredKey($role);

    $query = new QUERY($connection);

    $jobApplications = $query->getJobApplications();

    // Your job applications page content goes here
    require __DIR__ . '/../../view/admin/job.applications.blade.php';
