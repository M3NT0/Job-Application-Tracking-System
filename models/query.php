<?php

    class QUERY 
    {

        // Variable that stored database connection
        public $connection;

        public function __construct($connection)
        {
            // Initialization of database connection
            $this->connection = $connection;
        }

        // Functions for error handler inside the class
        protected static function errors(PDOException $e)
        {
            error_log("Connection Error: " . $e->getMessage());
            exit;
        }

        // GET the Applicant table value from the database
        public function getApplicantsDetails()
        {
            try 
            {
                $query = "SELECT 
                            applicant_id, 
                            firstName, 
                            lastName, 
                            email, 
                            phone, 
                            resume_link 
                          FROM Applicant";
                          
                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                $this->errors($e);
            }
        }

        // GET the Company table value from the database
        public function getCompanyDetails()
        {
            try
            {
                $query = "SELECT 
                            company_id, 
                            companyName 
                          FROM Company";

                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch(PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the PositionCategory table value from the database
        public function getPositionCategoryDetails()
        {
            try
            {
                $query = "SELECT 
                            category_id, 
                            categoryName 
                          FROM PositionCategory";

                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch(PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the Application table value from the database
        public function getApplicationDetails()
        {
            try
            {
                $query = "SELECT 
                            application_id,
                            applicant_id, 
                            job_id, 
                            created_at, 
                            updated_at 
                          FROM Application";

                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the JobPosting table value from the database
        public function getJobPostingDetails()
        {
            try
            {
                $query = "SELECT 
                            job_id, 
                            company_id, 
                            category_id, 
                            jobTitle, 
                            description, 
                            datePosted 
                          FROM JobPosting";

                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the list of jobs
        public function getListofJobs()
        {
            try
            {
                $query = "SELECT
                            jp.job_id as job_id, 
                            jp.jobTitle as jobTitle, 
                            c.companyName as company, 
                            pc.categoryName as category, 
                            jp.datePosted as datePosted
                          FROM JobPosting AS jp 
                          JOIN Company AS c ON jp.company_id = c.company_id 
                          JOIN PositionCategory AS pc ON jp.category_id = pc.category_id 
                          ORDER BY jp.datePosted DESC";

                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the number of applicants and details of each jobs
        public function getJobDetails($job_id)
        {
            try
            {
                $query = "SELECT
                            jp.job_id AS :job_id, 
                            jp.jobTitle AS jobTitle, 
                            c.companyName AS company, 
                            pc.categoryName AS category,
                            jp.description AS description, 
                            jp.datePosted AS datePosted,
                            (
                                SELECT COUNT(a.applicant_id) 
                                FROM Applicant AS a
                                INNER JOIN Application AS app ON a.applicant_id = app.applicant_id
                                WHERE app.job_id = jp.job_id
                            ) AS Number_of_Applicant
                          FROM JobPosting AS jp 
                          INNER JOIN Company AS c ON jp.company_id = c.company_id 
                          INNER JOIN PositionCategory AS pc ON jp.category_id = pc.category_id
                          WHERE jp.job_id = :job_id
                          GROUP BY jp.job_id, jp.jobTitle, c.companyName, pc.categoryName, jp.datePosted
                          ORDER BY jp.datePosted DESC";

                $stmt = $this->connection->prepare($query);
                $stmt->execute(
                    [
                        ':job_id' => $job_id
                    ]
                );

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the applicants that already applied on a specific jobs
        public function getAlreadyAppliedApplicants()
        {
            try
            {
                $query = "SELECT
                            jp.job_id AS job_id,
                            a.firstName AS firstName,
                            a.lastName AS lastName,
                            jp.jobTitle AS jobTitle,
                            a.email AS email,
                            a.phone AS phone,
                            a.resume_link AS resume_link,
                            jp.datePosted AS datePosted
                          FROM Applicant AS a
                          INNER JOIN Application AS app ON a.applicant_id = app.applicant_id
                          INNER JOIN JobPosting AS jp ON app.job_id = jp.job_id";

                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the job applications details in each job post 
        public function getJobApplications()
        {
            try
            {
                $query = "SELECT
                            jp.job_id AS job_id, 
                            jp.jobTitle AS jobTitle, 
                            c.companyName AS company,
                            (
                                SELECT COUNT(a.applicant_id) 
                                FROM Applicant AS a
                                INNER JOIN Application AS app ON a.applicant_id = app.applicant_id
                                WHERE app.job_id = jp.job_id
                            ) AS Number_of_Applicant
                          FROM JobPosting AS jp 
                          INNER JOIN Company AS c ON jp.company_id = c.company_id 
                          GROUP BY jp.job_id, jp.jobTitle, c.companyName
                          ORDER BY jp.datePosted ASC";

                $stmt = $this->connection->prepare($query);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the id of a specific table, mostly use in validation
        public function getTableId($strTable, $strId, $strName, $name)
        {
            try
            {
                $query = "SELECT $strId FROM $strTable WHERE $strName = :name LIMIT 1";

                $stmt = $this->connection->prepare($query);
                $stmt->execute(
                    [
                        ':name' => $name,
                    ]
                );

                return $stmt->fetchColumn();
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        public function getApplicantId ($email, $phone)
        {
            try
            {
                $query = "SELECT 
                            applicant_id
                          FROM Applicant 
                          WHERE email = :email AND phone = :phone
                          LIMIT 1";

                $stmt = $this->connection->prepare($query);
                $stmt->execute(
                    [
                        ':email' => $email,
                        ':phone' => $phone,
                    ]
                );

                return $stmt->fetchColumn();
            }
            catch(PDOException $e)
            {
                $this->errors($e);
            }
        }

        // GET the table value, specifically use in edit
        public function getTable($strTable, $strColumn, $strCondition, $conditionValue)
        {
            try
            {
                $query = "SELECT $strColumn FROM $strTable WHERE $strCondition = :conditionValue";

                $stmt = $this->connection->prepare($query);
                $stmt->execute(
                    [
                        ':conditionValue' => $conditionValue,
                    ]
                );

                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // POST the applicants details from the form body in the apply.view.php
        public function postApplicantDetails($first_name, $last_name, $email, $phone, $link)
        {
            try
            {
                $query = "INSERT INTO 
                            Applicant (firstName, lastName, email, phone, resume_link) 
                          VALUES 
                            (:firstName, :lastName, :email, :phone, :resume_link)";

                $stmt = $this->connection->prepare($query);
                $stmt->execute(
                    [
                        ':firstName'    => $first_name,
                        ':lastName'     => $last_name,
                        ':email'        => $email,
                        ':phone'        => $phone,
                        ':resume_link'  => $link,
                    ]
                );

                return $this->connection->lastInsertId();
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // POST the applications details after the insert of applicants details 
        public function postApplicationDetails($applicant_id, $job_id)
        {
            try
            {
                $query = "INSERT INTO
                            Application (applicant_id, job_id, created_at, updated_at)
                          VALUES
                            (:applicant_id, :job_id, NOW(), NOW())";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':applicant_id' => $applicant_id,
                        'job_id'        => $job_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }
    }