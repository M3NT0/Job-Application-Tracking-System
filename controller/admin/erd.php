<?php
    session_start_now();

    // Declaration and Initialization of database connection
    $db = new Database();
    $connection = $db->getConnection();

    require __DIR__ . '/../../config/path.php';

    // Check if the session role is already been set and equal to the $role value
    requiredKey($role);

    if ($_SERVER['REQUEST_METHOD'] === 'GET')
    {
        
    }

    // Passed the connection to QUERY class in models
    $query = new QUERY($connection);

    // GET the information from the database using the functions inside of the QUERY class
    $applicants = $query->getApplicantsDetails();
    $companies = $query->getCompanyDetails();
    $categories = $query->getPositionCategoryDetails();
    $applications = $query->getApplicationDetails();
    $jobpostings = $query->getJobPostingDetails();

    // Your erd page content goes here
    require __DIR__ . '/../../view/admin/erd.blade.php';