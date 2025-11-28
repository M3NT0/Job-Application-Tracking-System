<?php
    session_start_now();

    $db = new Database();
    $connection = $db->getConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        // Variables for the values from the form body and session
        $first_name = trim($_POST['first-name']);
        $last_name = trim($_POST['last-name']);
        $email = trim($_POST['email']);
        $phone = preg_replace('/\D/', '', $_POST['phone']);
        $link = trim($_POST['upload-link']);
        $csrf = trim($_POST['csrf_token']);
        $job_id = $_SESSION['job_id'];
        

        // Validator to check if all the values are passed to a certain requirements
        validateCsrf($csrf, '/apply-now');
        validateName($first_name, '/apply-now');
        validateName($last_name, '/apply-now');
        validateSessionId($job_id, '/apply-now');
        validateEmail($email);
        validatePhone($phone);
        validateURL($link);
        
        $applicant = validateApplyFormInfo(
            $connection, 
            $email, 
            $phone
        );
        
        // Passed the connection to QUERY class in models
        $query = new QUERY($connection);

        if ($applicant)
        {
            $applicant_id = $applicant;
        }
        else
        {
            // POST the information from the database using the functions inside of the QUERY clas
            $applicant_id = $query->postApplicantDetails(
                $first_name, 
                $last_name, 
                $email,
                $phone,
                $link,
            );
        }

        $result = $query->postApplicationDetails(
            $applicant_id,
            $job_id,
        );

        if ($result)
        {
            successHandler(
                201,
                'Created',
                'Application successful',
            );
            header("Location:" . baseUrl() . "/apply-now");
        }
        else
        {
            errorHandler(
                400,
                'Bad Request',
                null,
                'Invalid application. Please try again!',
                true,
                '/apply-now',
            );
        }
    }
    
    require __DIR__ . '/../view/apply.blade.php';