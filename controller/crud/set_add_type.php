<?php
    session_start_now();

    // Check and Store which type
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['type']))
    {
        $_SESSION['add_type'] = $_GET['type'];

        header("Location: " . baseUrl() . "/add");
        exit;
    }