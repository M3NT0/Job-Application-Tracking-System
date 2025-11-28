<?php

    // Url helper
    function baseUrl()
    {

        return rtrim(str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']));
        
    }

    // Session token provider
    function session_start_now()
    {
        session_start(
            [
                'cookie_lifetime' => 0,                         // Session cookie lifetime
                'cookie_httponly' => true,                      // JS cannot access cookie
                'cookie_secure' => isset($_SERVER['HTTPS']),    // Only over HTTPS
                'cookie_samesite' => 'Strict',                  // Prevent Csrf via third-party sites
            ]
        );
    }

    function splitName($fullName)
    {
        $fullName = trim(preg_replace('/\s+/', ' ', $fullName));
        $parts = explode(" ", $fullName);

        $lastName = array_pop($parts);
        $firstName = implode(" ", $parts);

        return [$firstName, $lastName];
    }
