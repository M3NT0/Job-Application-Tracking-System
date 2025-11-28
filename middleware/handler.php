<?php

    // Error Handler Function
    function errorHandler(
        $errorCode = 404,
        $errorTitle = "Not found" , 
        $errorMessage = "Sorry, page not found",
        $silent_errorMessage = "Sorry, page not found", 
        $silent = false, 
        $redirectUrl = null
    )
    {  
        // Response
        http_response_code($errorCode);

        // Logs
        error_log("Error $errorCode: $errorMessage");

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Check if the silent is true and url is also true
        if ($silent && $redirectUrl)
        {
            // Redirect user based on url value
            header("Location:" . baseUrl() . $redirectUrl);

            // Logs
            error_log("Error $errorCode: $silent_errorMessage");

            // Store message in session
            $_SESSION['silent_error_message'] = $silent_errorMessage;

            exit;
        }

        // Store message in session
        $_SESSION['error_message'] = $errorMessage;

        // Require the error handler view 
        require __DIR__ . "/../view/err/errorHandler.blade.php";
        exit;
    }

    // Error Handler Function
    function successHandler(
        $successCode = 201,
        $successTitle = "Created", 
        $successMessage = "Insert successful",
    )
    {  
        // Response
        http_response_code($successCode);

        // Logs
        error_log("[$successCode]: $successTitle");

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Store message in session
        $_SESSION['success'] = $successMessage;
    }