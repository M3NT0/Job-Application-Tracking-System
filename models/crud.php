<?php

    // Functionality for Inserting value in each table
    class CRUD
    {
 
        public $connection;

        public function __construct($connection)
        {
            $this->connection = $connection;
        }

        protected static function errors(PDOException $e)
        {
            error_log("Connection Error: " . $e->getMessage());
            exit;
        }

        // POST -> This add new applicant to the Applicant table
        public function postApplicant($first_name, $last_name, $email, $phone, $link)
        {
            try
            {
                $query = "INSERT INTO 
                            Applicant (firstName, lastName, email, phone, resume_link)
                          VALUES
                            (:firstName, :lastName, :email, :phone, :resume_link)";

                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':firstName'    => $first_name,
                        ':lastName'     => $last_name,
                        ':email'        => $email,
                        ':phone'        => $phone,
                        ':resume_link'  => $link,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }
        
        // POST -> This add new company in the Company table 
        public function postCompany($company)
        {
            try
            {
                $query = "INSERT INTO 
                            Company (companyName)
                          VALUES
                            (:companyName)";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':companyName' => $company,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // POST -> This add new category in PositionCategory Table
        public function postCategory($category)
        {
            try
            {
                $query = "INSERT INTO
                            PositionCategory (categoryName)
                          VALUES
                            (:categoryName)";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':categoryName' => $category,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // POST -> This add new application in Application table
        public function postApplication($applicant_id, $job_id)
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
                        ':job_id'       => $job_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // POST -> This add new job post in JobPosting table
        public function postJobPosting($company_id, $category_id, $jobTitle, $description)
        {
            try
            {
                $query = "INSERT INTO
                            JobPosting (company_id, category_id, jobTitle, description, datePosted)
                          VALUES
                            (:company_id, :category_id, :jobTitle, :description, CURDATE())";

                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':company_id'   => $company_id,
                        ':category_id'  => $category_id,
                        ':jobTitle'     => $jobTitle,
                        ':description'  => $description, 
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

    // Functionality for Updating a value in each table
    class EDIT extends CRUD
    {
        // PUT -> This add new applicant to the Applicant table
        public function putApplicant($first_name, $last_name, $email, $phone, $link, $edit_id)
        {
            try {
                $query = "UPDATE Applicant
                          SET 
                            firstName   = :firstName,
                            lastName    = :lastName,
                            email        = :email,
                            phone        = :phone,
                            resume_link  = :resume_link
                          WHERE applicant_id = :applicant_id";

                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':firstName'    => $first_name,
                        ':lastName'     => $last_name,
                        ':email'        => $email,
                        ':phone'        => $phone,
                        ':resume_link'  => $link,
                        ':applicant_id' => $edit_id,
                    ]
                );

                return $result;
            } catch (PDOException $e) {
                $this->errors($e); 
            }
        }

        
        // PUT -> This edit new company in the Company table 
        public function putCompany($company, $edit_id)
        {
            try
            {
                $query = "UPDATE Company
                          SET
                            companyName = :companyName
                          WHERE company_id = :company_id";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':companyName' => $company,
                        ':company_id'  => $edit_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // PUT -> This edit new category in PositionCategory Table
        public function putCategory($category, $edit_id)
        {
            try
            {
                $query = "UPDATE PositionCategory
                          SET
                            categoryName = :categoryName
                          WHERE category_id = :category_id";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':categoryName' => $category,
                        ':category_id'  => $edit_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // PUT -> This edit new application in Application table
        public function putApplication($applicant_id, $job_id, $edit_id)
        {
            try
            {
                $query = "UPDATE Application
                          SET 
                            applicant_id = :applicant_id,
                            job_id       = :job_id,
                            updated_at   = NOW()
                          WHERE application_id = :application_id";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':applicant_id'     => $applicant_id,
                        ':job_id'           => $job_id,
                        ':application_id'   => $edit_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // PUT -> This edit new job post in JobPosting table
        public function putJobPosting($company_id, $category_id, $jobTitle, $description, $edit_id)
        {
            try
            {
                $query = "UPDATE JobPosting
                          SET 
                            company_id   = :company_id,
                            category_id  = :category_id,
                            jobTitle     = :jobTitle,
                            description  = :description,
                            datePosted   = CURDATE()
                          WHERE job_id = :job_id";

                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':company_id'   => $company_id,
                        ':category_id'  => $category_id,
                        ':jobTitle'     => $jobTitle,
                        ':description'  => $description,
                        ':job_id'       => $edit_id,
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

    // Functionality for Deleting a value in each table
    class DELETE extends CRUD
    {
        // DELETE -> This delete a row in the Applicant table 
        public function deleteApplicant($delete_id)
        {
            try {
                $query = "DELETE FROM Applicant WHERE applicant_id = :applicant_id";

                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':applicant_id' => $delete_id,
                    ]
                );

                return $result;
            } catch (PDOException $e) {
                $this->errors($e); 
            }
        }

        
        // DELETE -> This delete a row in the Company table 
        public function deleteCompany($delete_id)
        {
            try
            {
                $query = "DELETE FROM Company WHERE company_id = :company_id";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':company_id'  => $delete_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // DELETE -> This delete a row in PositionCategory Table
        public function deleteCategory($delete_id)
        {
            try
            {
                $query = "DELETE FROM PositionCategory WHERE category_id = :category_id";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':category_id'  => $delete_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // DELETE -> This delete a row in Application table
        public function deleteApplication($delete_id)
        {
            try
            {
                $query = "DELETE FROM Application WHERE application_id = :application_id";
                
                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':application_id'   => $delete_id,
                    ]
                );

                return $result;
            }
            catch (PDOException $e)
            {
                $this->errors($e);
            }
        }

        // DELETE -> This edit new job post in JobPosting table
        public function deleteJobPosting($delete_id)
        {
            try
            {
                $query = "DELETE FROM JobPosting WHERE job_id = :job_id";

                $stmt = $this->connection->prepare($query);
                $result = $stmt->execute(
                    [
                        ':job_id'       => $delete_id,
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