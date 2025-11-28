<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION = []; // 1. Clear session array

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    // 2. Destroy session file
    session_destroy();
    header("Location:" . baseUrl() . "/admin");