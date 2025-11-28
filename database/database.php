<?php

    // Database Class 
    class Database 
    {   
        // Declared variable
        public $connection;

        public function __construct()
        {
            require __DIR__ . '/../config/path.php';

            try
            {   
                // Data Source Name, this required [host, port, dbname, charset, user, and password] to run
                $dsn = "mysql:host={$database['host']};port={$database['port']};dbname={$database['dbname']};charset={$database['charset']}";
                
                // PDO use to make a secure connection to my database
                $this->connection = new PDO($dsn, $database['user'], $database['password']);

                // Error Handler Message
                $this->connection->setAttribute(
                    PDO::ATTR_ERRMODE, 
                    PDO::ERRMODE_EXCEPTION
                );

                // Logs, seen in the compiler if the connection is successful
                error_log("[" . 200 . "]" . " Database connected successfully");
            }
            catch (PDOException $e)
            {
                // Error Handler 
                errorHandler(   
                    500,
                    'Server Error',
                    $e->getMessage(),           // The message from the (Error handler Message)
                    null, 
                    true,
                    '/'
                );
                exit;
            }
        }

        public function getConnection(): PDO
        {   
            // Return the $this->connection result
            return $this->connection;
        }
    }