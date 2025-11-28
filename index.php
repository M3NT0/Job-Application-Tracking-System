<?php

    require_once 'config/env_loader.php';
    require_once 'database/database.php';
    require_once 'models/query.php';
    require_once 'models/crud.php';
    require_once 'middleware/validator.php';
    require 'middleware/csrf.php';
    require 'middleware/pageguard.php';
    require 'middleware/handler.php';
    require 'utils/helper.php';
    require 'router.php';