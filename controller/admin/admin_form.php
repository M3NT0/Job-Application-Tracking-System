<?php
    session_start_now();

    require __DIR__ . '/../../config/path.php';

    // Check if the session token is already set, so it won't need to be set again
    if (isset($_SESSION['key']) && isset($_SESSION['role']))
    {
        // Redirect to admin panel    
        header("Location:". baseUrl() . '/admin/panel');
        exit;
    }
    
    // Check if the key have value and if it not equal to the $admin value
    if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {   
        // Validate csrf token
        validateCsrf(trim($_POST['csrf_token']), '/admin');

        // Validate and store the result of admin key
        $validatedKey = validateAdminKey(trim($_POST['key']), $admin, '/admin');

        // Set the session key and role after login
        $_SESSION['key'] = $validatedKey;
        $_SESSION['role'] = $role;

        // Check if the session token is already been set for the first time
        if (isset($_SESSION['key']) && isset($_SESSION['role']))
        {
            // Redirect to admin panerl    
            header("Location:". baseUrl() . '/admin/panel');
            exit;
        }
        else
        {
            errorHandler(
                403,
                'Forbidden',
                null,
                'Access Denied',
                true,
                '/admin',
            );
            exit;
        }
    }

    require __DIR__ . '/../../view/admin/admin.form.blade.php';

    
