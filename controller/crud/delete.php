<?php

    session_start_now();

    $db = new Database();
    $connection = $db->getConnection();

    require __DIR__ . '/../../config/path.php';

    // Check if the session role is already been set and equal to the $role value
    requiredKey($role);

    // Variables
    $type = $_SESSION['delete_type'];
    $id = $_GET['id'];

    // Validate session id
    validateSessionId($id, '/delete?id=' . urlencode($id));

    // Check which type of table where row will be deleted
    switch($type)
    {
        case 'applicant':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['confirm'] === 'yes')
            {
                $query = new DELETE($connection);
                $result = $query->deleteApplicant($id);

                // Check if the values already deleted in the table
                if ($result)
                {
                    error_log("[". 201 ."] Applicant deleted successfully");
                    header("Location:". baseUrl() . '/admin/erd');
                    exit;
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid delete id, Please try again!',
                        true,
                        '/delete?id=' . urlencode($id),
                    );
                }
            }

            require __DIR__ . '/../../view/crud/confirm.delete.blade.php';
            exit;

        case 'company':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['confirm'] === 'yes')
            {
                $query = new DELETE($connection);
                $result = $query->deleteCompany($id);

                // Check if the values already deleted in the table
                if ($result)
                {
                    error_log("[". 201 ."] Company deleted successfully");
                    header("Location:". baseUrl() . '/admin/erd');
                    exit;
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid delete id, Please try again!',
                        true,
                        '/delete?id=' . urlencode($id),
                    );
                }
            }

            require __DIR__ . '/../../view/crud/confirm.delete.blade.php';
            exit;
        
        case 'category':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['confirm'] === 'yes')
            {
                $query = new DELETE($connection);
                $result = $query->deleteCategory($id);

                // Check if the values already deleted in the table
                if ($result)
                {
                    error_log("[". 201 ."] Category deleted successfully");
                    header("Location:". baseUrl() . '/admin/erd');
                    exit;
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid delete id, Please try again!',
                        true,
                        '/delete?id=' . urlencode($id),
                    );
                }
            }

            require __DIR__ . '/../../view/crud/confirm.delete.blade.php';
            exit;

        case 'application':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['confirm'] === 'yes')
            {
                $query = new DELETE($connection);
                $result = $query->deleteApplication($id);

                // Check if the values already deleted in the table
                if ($result)
                {
                    error_log("[". 201 ."] Application deleted successfully");
                    header("Location:". baseUrl() . '/admin/erd');
                    exit;
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid delete id, Please try again!',
                        true,
                        '/delete?id=' . urlencode($id),
                    );
                }
            }

            require __DIR__ . '/../../view/crud/confirm.delete.blade.php';
            exit;
        
        case 'jobpost':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['confirm'] === 'yes')
            {
                $query = new DELETE($connection);
                $result = $query->deleteJobPosting($id);

                // Check if the values already deleted in the table
                if ($result)
                {
                    error_log("[". 201 ."] Job post deleted successfully");
                    header("Location:". baseUrl() . '/admin/erd');
                    exit;
                }
                else
                {
                    errorHandler(
                        400,
                        'Bad Request',
                        null,
                        'Invalid delete id, Please try again!',
                        true,
                        '/delete?id=' . urlencode($id),
                    );
                }
            }

            require __DIR__ . '/../../view/crud/confirm.delete.blade.php';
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