<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>


<section>

    <div class="erd-panel-image">
        <img src="/assets/images/chen-notation-erd-another.png" alt="Erd Image">
    </div>

    <div class="details-header-container">
        <h2 class="erd-h2">Applicant Details Table</h2>
        <a href="<?= baseUrl() ?>/set-add-type?type=applicant">Add new applicant</a>
    </div>

    <div class="table-container">
        <table>

            <!-- Table Columns Names (Attributes) -->
            <tr class="table-row">
                <th class="table-head">ID</th>
                <th class="table-head table-data-justify">First Name</th>
                <th class="table-head table-data-justify">Last Name</th>
                <th class="table-head table-data-justify">Email</th>
                <th class="table-head table-data-justify">Phone</th>
                <th class="table-head table-data-justify">Resume Link</th>
                <th class="table-head table-data-justify">Actions</th>
            </tr>

            <!-- Data from the database (Entity) -->
            <?php if($applicants && count($applicants) > 0): ?>
                <?php foreach($applicants as $applicant): ?>
                    <tr class="table-row">

                        <td class="table-data"><?= htmlspecialchars($applicant['applicant_id']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applicant['firstName']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applicant['lastName']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applicant['email']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applicant['phone']) ?></td>
                        <td class="table-data resume_link table-data-justify"><?= htmlspecialchars($applicant['resume_link']) ?></td>

                        <td class="table-data table-data-justify">
                            <a href="<?= baseUrl() ?>/set-edit-type?type=applicant&id=<?= urlencode($applicant['applicant_id']) ?>" class="edit-link">Edit</a>
                            <a href="<?= baseUrl() ?>/set-delete-type?type=applicant&id=<?= urlencode($applicant['applicant_id']) ?>" class="delete-link">Delete</a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="table-row">
                    <td class="table-data">No applicants found </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="details-header-container">
        <h2 class="erd-h2">Company Details Table</h2>
        <a href="<?= baseUrl() ?>/set-add-type?type=company">Add new company</a>
    </div>

    <div class="table-container">
        <table>

            <!-- Table Columns Names (Attributes) -->
            <tr class="table-row">
                <th class="table-head table-data-justify">ID</th>
                <th class="table-head table-data-justify">Company</th>
                <th class="table-head table-data-justify">Actions</th>
            </tr>

            <!-- Data from the database (Entity) -->
            <?php if($companies && count($companies) > 0): ?>
                <?php foreach($companies as $company): ?>
                    <tr class="table-row">

                        <td class="table-data table-data-justify"><?= htmlspecialchars($company['company_id']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($company['companyName']) ?></td>

                        <td class="table-data table-data-justify">
                            <a href="<?= baseUrl() ?>/set-edit-type?type=company&id=<?= urlencode($company['company_id']) ?>" class="edit-link">Edit</a>
                            <a href="<?= baseUrl() ?>/set-delete-type?type=company&id=<?= urlencode($company['company_id']) ?>" class="delete-link">Delete</a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="table-row">
                    <td class="table-data">No company found </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="details-header-container">
        <h2 class="erd-h2">Position Category Details Table</h2>
        <a href="<?= baseUrl() ?>/set-add-type?type=category">Add new category</a>
    </div>

    <div class="table-container">
        <table>

            <!-- Table Columns Names (Attributes) -->
            <tr class="table-row">
                <th class="table-head table-data-justify">ID</th>
                <th class="table-head table-data-justify">Category</th>
                <th class="table-head table-data-justify">Actions</th>
            </tr>

            <!-- Data from the database (Entity) -->
            <?php if($categories && count($categories) > 0): ?>
                <?php foreach($categories as $category): ?>
                    <tr class="table-row">

                        <td class="table-data table-data-justify"><?= htmlspecialchars($category['category_id']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($category['categoryName']) ?></td>

                        <td class="table-data table-data-justify">
                            <a href="<?= baseUrl() ?>/set-edit-type?type=category&id=<?= urlencode($category['category_id']) ?>" class="edit-link">Edit</a>
                            <a href="<?= baseUrl() ?>/set-delete-type?type=category&id=<?= urlencode($category['category_id']) ?>" class="delete-link">Delete</a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="table-row">
                    <td class="table-data">No category found </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="details-header-container">
        <h2 class="erd-h2">Application Details Table</h2>
        <a href="<?= baseUrl() ?>/set-add-type?type=application">Add new application</a>
    </div>

    <div class="table-container">
        <table>

            <!-- Table Columns Names (Attributes) -->
            <tr class="table-row">
                <th class="table-head">ID</th>
                <th class="table-head">Applicants ID</th>
                <th class="table-head">Job ID</th>
                <th class="table-head table-data-justify">Created At</th>
                <th class="table-head table-data-justify">Updated At</th>
                <th class="table-head table-data-justify">Actions</th>
            </tr>

            <!-- Data from the database (Entity) -->
            <?php if($applications && count($applications) > 0): ?>
                <?php foreach($applications as $application): ?>
                    <tr class="table-row">

                        <td class="table-data"><?= htmlspecialchars($application['application_id']) ?></td>
                        <td class="table-data"><?= htmlspecialchars($application['applicant_id']) ?></td>
                        <td class="table-data"><?= htmlspecialchars($application['job_id']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($application['created_at']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($application['updated_at']) ?></td>

                        <td class="table-data table-data-justify">
                            <a href="<?= baseUrl() ?>/set-edit-type?type=application&id=<?= urlencode($application['application_id']) ?>" class="edit-link">Edit</a>
                            <a href="<?= baseUrl() ?>/set-delete-type?type=application&id=<?= urlencode($application['application_id']) ?>" class="delete-link">Delete</a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="table-row">
                    <td class="table-data">No applications found </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="details-header-container">
        <h2 class="erd-h2">Job Posting Details Table</h2>
        <a href="<?= baseUrl() ?>/set-add-type?type=jobpost">Add new job post</a>
    </div>

    <div class="table-container">
        <table>

            <!-- Table Columns Names (Attributes) -->
            <tr class="table-row">
                <th class="table-head">ID</th>
                <th class="table-head">Company ID</th>
                <th class="table-head">Category ID</th>
                <th class="table-head table-data-justify">Job Title</th>
                <th class="table-head table-data-justify">Description</th>
                <th class="table-head table-data-justify">Date Posted</th>
                <th class="table-head table-data-justify">Actions</th>
            </tr>

            <!-- Data from the database (Entity) -->
            <?php if($jobpostings && count($jobpostings) > 0): ?>
                <?php foreach($jobpostings as $jobposting): ?>
                    <tr class="table-row">

                        <td class="table-data"><?= htmlspecialchars($jobposting['job_id']) ?></td>
                        <td class="table-data"><?= htmlspecialchars($jobposting['company_id']) ?></td>
                        <td class="table-data"><?= htmlspecialchars($jobposting['category_id']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($jobposting['jobTitle']) ?></td>
                        <td class="table-data description table-data-justify"><?= htmlspecialchars($jobposting['description']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($jobposting['datePosted']) ?></td>

                        <td class="table-data table-data-justify">
                            <a href="<?= baseUrl() ?>/set-edit-type?type=jobpost&id=<?= urlencode($jobposting['job_id']) ?>" class="edit-link">Edit</a>
                            <a href="<?= baseUrl() ?>/set-delete-type?type=jobpost&id=<?= urlencode($jobposting['job_id']) ?>" class="delete-link">Delete</a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="table-row">
                    <td class="table-data">No job posted found </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>