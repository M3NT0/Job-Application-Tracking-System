<?php

    // Page Guard Function
    // - Prevents users that don't have access to a specific pages
    function requiredKey($roles)
    {
        // Check if the session is not set
        if (session_status() === PHP_SESSION_NONE) 
        {
            session_start_now();
        }
        
        // Check if the session role is not set and not equal to the roles
        if (!isset($_SESSION['role']) || $roles !== $_SESSION['role']) 
        {
            errorHandler(
                403,
                'Forbidden',
                'Access denied',
                null,
                false,   
                null,
            );
        }

    }