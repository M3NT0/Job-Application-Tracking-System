<?php

    session_start_now();

    $db = new Database();
    $connection = $db->getConnection();

    require __DIR__ . '/../../config/path.php';

    // Check if the session role is already been set and equal to the $role value
    requiredKey($role);

    // Store session id
    $type = $_SESSION['add_type'];

    // Validate session id
    validateSessionId($type, '/add');

    // Check which type of table will be added a new row
    switch($type)
    {
        case 'applicant':
            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {
                // Variables 
                $first_name = trim($_POST['first-name']);
                $last_name = trim($_POST['last-name']);
                $email = trim($_POST['email']);
                $phone = preg_replace('/\D/', '', $_POST['phone']);
                $link = trim($_POST['upload-link']);
                $csrf = trim($_POST['csrf_token']);

                // Validations
                validateCsrf($csrf, '/add');
                validateName($first_name, '/add');
                validateName($last_name, '/add');;
                validateEmail($email);
                validatePhone($phone);
                validateURL($link);

                $query = new CRUD($connection);
                $result = $query->postApplicant(
                    $first_name, 
                    $last_name, 
                    $email, 
                    $phone, 
                    $link
                );

                // Check if the values already inserted in the table
                if ($result)
                {
                    successHandler(
                        201,
                        'Created',
                        'Add one row successfully',
                    );
                    header("Location:". baseUrl() . "/add");
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid Applicant, Please try again!',
                        true,
                        '/add',
                    );
                }
            }

            require __DIR__ . '/../../view/crud/add.applicant.blade.php';
            exit;

        case 'company':
            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {   
                // Variables
                $company = trim($_POST['company']);

                // Validation
                validateCsrf($_POST['csrf_token'], '/add');
                validateName($company, '/add');

                // Insert values into database table
                $query = new CRUD($connection);
                $result = $query->postCompany($company);
                
                // Check the result
                if ($result)
                {
                    successHandler(
                        201,
                        'Created',
                        'Add one row successfully',
                    );
                    header("Location:". baseUrl() . "/add");
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid Company, Please try again!',
                        true,
                        '/add',
                    );
                    exit;
                }
            }

            require __DIR__ . '/../../view/crud/add.company.blade.php';
            exit;

        case 'category':
            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {   
                // Variables
                $category = trim($_POST['category']);

                // Validation
                validateCsrf($_POST['csrf_token'], '/add');
                validateName($category, '/add');

                // Insert values into database table
                $query = new CRUD($connection);
                $result = $query->postCategory($category);
                
                // Check the result
                if ($result)
                {
                    successHandler(
                        201,
                        'Created',
                        'Add one row successfully',
                    );
                    header("Location:". baseUrl() . "/add");
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid Category, Please try again!',
                        true,
                        '/add',
                    );
                    exit;
                }
            }

            require __DIR__ . '/../../view/crud/add.category.blade.php';
            exit;

        case 'application':
            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {
                // Split the Applicant name into two parts
                $names = splitName($_POST['applicant-name']);

                // Variables
                $first_name = $names[0];
                $last_name = $names[1];
                $jobTitle = trim($_POST['jobTitle']);

                // Validation
                validateCsrf($_POST['csrf_token'], '/add');
                validateName($first_name, '/add');
                validateName($last_name, '/add');
                validateName($jobTitle, '/add');

                $first_name_id = validateNameIntoId(
                    $connection,
                    'Applicant',
                    'applicant_id',
                    'firstName',
                    $first_name,
                );

                $last_name_id = validateNameIntoId(
                    $connection,
                    'Applicant',
                    'applicant_id',
                    'lastName',
                    $last_name,
                );

                $applicant_id = validateEqualId(
                    $first_name_id, 
                    $last_name_id, 
                    '/add'
                );
                
                $job_id = validateNameIntoId(
                    $connection,
                    'JobPosting',
                    'job_id',
                    'jobTitle',
                    $jobTitle,
                );

                // Insert values into the database table
                $query = new CRUD($connection);
                $result = $query->postApplication($applicant_id, $job_id);

                // Check the result
                if ($result)
                {
                    successHandler(
                        201,
                        'Created',
                        'Add one row successfully',
                    );
                    header("Location:". baseUrl() . "/add");
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid Application, Please try again!',
                        true,
                        '/add',
                    );
                    exit;
                }

            }

            require __DIR__ . '/../../view/crud/add.application.blade.php';
            exit;

        case 'jobpost':
            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {
                // Variables
                $jobTitle = trim($_POST['jobTitle']);
                $company = trim($_POST['company']);
                $category = trim($_POST['category']);
                $description = trim($_POST['description']);
                $csrf = trim($_POST['csrf_token']);

                // Validation
                validateCsrf($csrf, '/add');
                validateName($jobTitle, '/add');
                validateName($company, '/add');
                validateName($category, '/add');
                validateText($description, '/add');

                $company_id = validateNameIntoId(
                    $connection,
                    'Company', 
                    'company_id', 
                    'companyName', 
                    $company
                );

                $category_id = validateNameIntoId(
                    $connection,
                    'PositionCategory', 
                    'category_id', 
                    'categoryName', 
                    $category
                );

                // Insert values into the database table
                $query = new CRUD($connection);
                $result = $query->postJobPosting(
                    intval($company_id), 
                    intval($category_id), 
                    $jobTitle, 
                    $description
                );

                // Check if the values already inserted in the table
                if ($result)
                {
                    successHandler(
                        201,
                        'Created',
                        'Add one row successfully',
                    );
                    header("Location:". baseUrl() . "/add");
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid Job Post, Please try again!',
                        true,
                        '/add',
                    );
                    exit;
                }
            }


            // Your job posting page content goes here
            require __DIR__ . '/../../view/crud/add.job.post.blade.php';
            exit;

        default:
            errorHandler(
                403,
                'Forbidden',
                'The for you trying to access is not found!',
                null,
                false,
                null
            );
            exit;
    }