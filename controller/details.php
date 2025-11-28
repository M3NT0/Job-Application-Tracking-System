<?php
    session_start_now();

    // Declaration and Initialization of database connection
    $db = new Database();
    $connection = $db->getConnection();

    // Check the id value that will be set inside of session
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id']))
    {
        $job_id = intval($_GET['id']);

        $result = validatejobID($connection, $job_id);

        if ($result)
        {
            // Set the job_id inside of session
            $_SESSION['job_id'] = $job_id;

            // Logs to let the developer know that id is already stored and ok
            error_log("[" . 200 . "] Session ID stored successfully");
        }
        else
        {
            // Error Handler
            errorHandler(
                400,
                'Bad Request',
                'Invalid ID, Please try again.',
                null,
                false,
                null,
            );
        }
    }
    
    // Passed the connection to QUERY class in models
    $query = new QUERY($connection);

    // GET the information from the database using the functions inside of the QUERY class
    $job_details = $query->getJobDetails($_SESSION['job_id']);

    require __DIR__ . '/../view/details.blade.php';