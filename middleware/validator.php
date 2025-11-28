<?php

    function validateSessionId($id, $url)
    {
        if (!isset($id)) 
        {
            errorHandler(
                400,
                'Bad Request',
                null,
                'No job selected',
                true,
                $url,
            );
            exit;
        }
    }

    function validateEmail($email)
    {
        if (!isset($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
            errorHandler(
                400, 
                'Bad Request',
                null, 
                'Invalid email',
                true,
                '/apply-now',
            );
            exit;
        }
    }

    function validateName($name, $url)
    {
        if (!isset($name) || !preg_match("/^[a-zA-Z\s'-]{3,}$/", $name)) 
        {
            errorHandler(
                400, 
                'Bad Request',
                null, 
                'Invalid input',
                true,
                $url,
            );
            exit;
        }
    }

    function validateText($text, $url)
    {
        if (!isset($text)) 
        {
            errorHandler(
                400,
                'Bad Request',
                null,
                'Invalid description input.',
                true,
                $url
            );
        }
    }

    function validatePhone($phone)
    {
        if (strlen($phone) > 11)
        {
            errorHandler(
                400,
                'Bad Request',
                null,
                'Invalid phone number',
                true,
                '/apply-now',
            );
            exit;
        }
    }

    function validateURL($link)
    {
        if (!isset($link) || !filter_var($link, FILTER_VALIDATE_URL))
        {
            errorHandler(
                400,
                'Bad request',
                null,
                'Invalid URL',
                true,
                '/apply-now',
            );
            exit;
        }
    }

    function validateAdminKey($key, $admin, $url)
    {
        if ($key === $admin)
        {
            return $key;
        }
        else
        {
            errorHandler(
                400,
                'Bad Request',
                null,
                'Invalid admin key',
                true,
                $url,
            );
            exit;
        }
    }

    function validateCsrf($token, $url)
    {
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) 
        {
            errorHandler(
                403,
                'Forbidden',
                null,
                'Invalid CSRF token',
                true,
                $url,
            );
            exit;
        }
    }

    function validatejobID($connection, $job_id)
    {
        // Validation if the job_id did exist inside of the database
        $validate = "SELECT 
                        job_id 
                    FROM JobPosting 
                    WHERE job_id = :job_id";

        $stmt = $connection->prepare($validate);
        $result = $stmt->execute(
            [
                ':job_id' => $job_id
            ]
        );

        return $result;
    }

    function validateNameIntoId($connection, $table, $id, $colName, $name)
    {
        $query = new QUERY($connection);
        $result = $query->getTableId($table, $id, $colName, $name);

        return $result;
    }

    function validateApplyFormInfo($connection, $email, $phone)
    {
        $query = new QUERY($connection);
        $result = $query->getApplicantId($email, $phone);

        return $result;
    }

    function validateEqualId($first_name_id, $last_name_id, $url)
    {
        if ($first_name_id === $last_name_id)
        {
            return $first_name_id;
        }
        else
        {
            errorHandler(
                400,
                'Bad Request',
                null,
                'Invalid applicant name',
                true,
                $url
            );
        }
    }
