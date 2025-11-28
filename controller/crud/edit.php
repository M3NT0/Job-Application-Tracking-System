<?php

    session_start_now();

    $db = new Database();
    $connection = $db->getConnection();

    require __DIR__ . '/../../config/path.php';

    // Check if the session role is already been set and equal to the $role value
    requiredKey($role);

    // Variables
    $type = $_SESSION['edit_type'];
    $id = $_GET['id'];

    // Validate session id
    validateSessionId($id, '/edit?id=' . urlencode($id));

    // Check which type of table should be edit
    switch ($type)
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
                validateCsrf($csrf, '/edit?id=' . urlencode($id));
                validateName($first_name, '/edit?id=' . urlencode($id));
                validateName($last_name, '/edit?id=' . urlencode($id));
                validateEmail($email);
                validatePhone($phone);
                validateURL($link);

                // Update values
                $query = new EDIT($connection);
                $result = $query->putApplicant(
                    $first_name,
                    $last_name,
                    $email,
                    $phone,
                    $link,
                    $id
                );

                // Check if the values already updated in the table
                if ($result)
                {
                    successHandler(
                        201,
                        'Updated',
                        'Update one row successfully',
                    );
                    header("Location:". baseUrl() . '/edit?id=' . urlencode($id));
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid update, Please try again!',
                        true,
                        '/edit?id=' . urlencode($id),
                    );
                    exit;
                }

            }

            // Read values
            $query = new QUERY($connection);
            $read = $query->getTable(
                'Applicant', 
                'firstName, lastName, email, phone, resume_link',
                'applicant_id',
                $id,
            );

            require __DIR__ . '/../../view/crud/edit.applicant.blade.php';
            exit;

        case 'company':

            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {
                // Variables
                $company = trim($_POST['company']);
                $csrf = trim($_POST['csrf_token']);

                // Validation
                validateCsrf($csrf, '/edit?id=' . urlencode($id));
                validateName($company, '/edit?id=' . urlencode($id));
                
                // Update values
                $query = new EDIT($connection);
                $result = $query->putCompany($company, $id);

                // Check if the values already updated in the table
                if ($result)
                {
                    successHandler(
                        201,
                        'Updated',
                        'Update one row successfully',
                    );
                    header("Location:". baseUrl() . '/edit?id=' . urlencode($id));
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid update, Please try again!',
                        true,
                        '/edit?id=' . urlencode($id),
                    );
                    exit;
                }
            }

            // Read values
            $query = new QUERY($connection);
            $read = $query->getTable(
                'Company', 
                'companyName',
                'company_id',
                $id,
            );

            require __DIR__ . '/../../view/crud/edit.company.blade.php';
            exit;

        case 'category':

            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {
                // Variables
                $category = trim($_POST['category']);
                $csrf = trim($_POST['csrf_token']);

                // Validation
                validateCsrf($csrf, '/edit?id=' . urlencode($id));
                validateName($category, '/edit?id=' . urlencode($id));
                
                // Update values
                $query = new EDIT($connection);
                $result = $query->putCategory($category, $id);

                // Check if the values already updated in the table
                if ($result)
                {
                    successHandler(
                        201,
                        'Updated',
                        'Update one row successfully',
                    );
                    header("Location:". baseUrl() . '/edit?id=' . urlencode($id));
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid update, Please try again!',
                        true,
                        '/edit?id=' . urlencode($id),
                    );
                    exit;
                }
            }

            // Read values
            $query = new QUERY($connection);
            $read = $query->getTable(
                'PositionCategory', 
                'categoryName',
                'category_id',
                $id,
            );

            require __DIR__ . '/../../view/crud/edit.category.blade.php';
            exit;

        case 'application':

            if ($_SERVER['REQUEST_METHOD'] === 'POST')
            {
                // Variables
                $applicant_id = intval($_POST['applicant-id']);
                $job_id = intval($_POST['job-id']);
                $csrf = trim($_POST['csrf_token']);

                // Validation
                validateCsrf($csrf, '/edit?id=' . urlencode($id));

                // Update values
                $query = new EDIT($connection);
                $result = $query->putApplication(
                    $applicant_id, 
                    $job_id, 
                    $id
                );

                // Check if the values already updated in the table
                if ($result)
                {
                    successHandler(
                        201,
                        'Updated',
                        'Update one row successfully',
                    );
                    header("Location:". baseUrl() . '/edit?id=' . urlencode($id));
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid update, Please try again!',
                        true,
                        '/edit?id=' . urlencode($id),
                    );
                    exit;
                }
            }

            // Read values
            $query = new QUERY($connection);
            $read = $query->getTable(
                'Application', 
                'applicant_id, job_id',
                'application_id',
                $id,
            );

            require __DIR__ . '/../../view/crud/edit.application.blade.php';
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
                validateCsrf($csrf, '/edit?id=' . urlencode($id));
                validateName($jobTitle, '/edit?id=' . urlencode($id));
                validateName($description, '/edit?id=' . urlencode($id));

                // Update values
                $query = new EDIT($connection);
                $result = $query->putJobPosting(
                    intval($company_id),
                    intval($category_id),
                    $jobTitle,
                    $description,
                    $id
                );

                // Check if the values already updated in the table
                if ($result)
                {
                    successHandler(
                        201,
                        'Updated',
                        'Update one row successfully',
                    );
                    header("Location:". baseUrl() . '/edit?id=' . urlencode($id));
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid update, Please try again!',
                        true,
                        '/edit?id=' . urlencode($id),
                    );
                    exit;
                }
            }

            // Read values
            $query = new QUERY($connection);
            $read = $query->getTable(
                'JobPosting', 
                'company_id, category_id, jobTitle, description',
                'job_id',
                $id,
            );

            require __DIR__ . '/../../view/crud/edit.job.post.blade.php';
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