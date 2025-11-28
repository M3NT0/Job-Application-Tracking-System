<?php
    
    // Declaration and Initialization of database connection
    $db = new Database();
    $connection = $db->getConnection();

    // Passed the connection to QUERY class in models
    $query = new QUERY($connection);
    
    // GET the information from the database using the functions inside of the QUERY class
    $list_of_jobs = $query->getListofJobs();

    require __DIR__ . '/../view/jobs.blade.php';