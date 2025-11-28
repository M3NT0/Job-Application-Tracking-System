<?php

    loadEnv();
    
    // Routes Storage
    $routes = 
    [
        '/'                     => 'controller/home.php',
        '/jobs'                 => 'controller/jobs.php',
        '/companies'            => 'controller/companies.php',
        '/categories'           => 'controller/categories.php',
        '/details'              => 'controller/details.php',
        '/apply-now'            => 'controller/apply.php',
        '/privacy-policy'       => 'controller/privacy.php',
        '/terms-and-conditions' => 'controller/terms.php',
        '/admin'                => 'controller/admin/admin_form.php',
        '/admin/panel'          => 'controller/admin/admin_panel.php',
        '/admin/applicants'     => 'controller/admin/applicants.php',
        '/admin/applications'   => 'controller/admin/job_applications.php',
        '/admin/erd'            => 'controller/admin/erd.php',
        '/admin/logout'         => 'controller/admin/admin_logout.php',
        '/edit'                 => 'controller/crud/edit.php',
        '/delete'               => 'controller/crud/delete.php',
        '/add'                  => 'controller/crud/add.php',
        '/set-edit-type'        => 'controller/crud/set_edit_type.php',
        '/set-add-type'         => 'controller/crud/set_add_type.php',
        '/set-delete-type'      => 'controller/crud/set_delete_type.php',
    ];

    // Database Credentials Storage
    $database = 
    [
        'host'     => getenv('DB_HOST'),
        'port'     => getenv('DB_PORT'),
        'dbname'   => getenv('DB_NAME'),
        'user'     => getenv('DB_USER'),
        'password' => getenv('DB_PASSWORD'),
        'charset'  => getenv('DB_CHARSET'),
    ];

    // Admin and Role Storage
    $admin = getenv('ADMIN_KEY');
    $role = 'admin';