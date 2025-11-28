<?php

    class Csrf
    {
        
        // Generate Token
        public static function generateToken() 
        {
            if (session_status() !== PHP_SESSION_ACTIVE) 
            {
                session_start_now();
            }

            // Generate a new random token every time
            $token = bin2hex(random_bytes(32));
            $_SESSION['csrf_token'] = $token;

            return $token;
        }

        // Input for generating Csrf Token
        public static function getHiddenInput() 
        {
            return '<input type="hidden" id="csrf_token" name="csrf_token" value="' . self::generateToken() . '">';
        }

        // Validate Csrf Token
        public static function validateToken($token) 
        {
            if (session_status() !== PHP_SESSION_ACTIVE) 
            {
                session_start_now();
            }

            return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
        }
    }