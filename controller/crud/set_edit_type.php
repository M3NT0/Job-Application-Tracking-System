<?php
    session_start_now();

    // Check and Store which type and id
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id']))
    {
        $_SESSION['edit_type'] = $_GET['type'];
        $id = $_GET['id'];

        header("Location: " . baseUrl() . "/edit?id=" . urlencode($id));
        exit;
    }