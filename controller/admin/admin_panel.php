<?php
    session_start_now();

    require __DIR__ . '/../../config/path.php';

    // Check if the session role is already been set and equal to the $role value
    requiredKey($role);

    // Your admin panel page content goes here
    require __DIR__ . '/../../view/admin/admin.panel.blade.php';

