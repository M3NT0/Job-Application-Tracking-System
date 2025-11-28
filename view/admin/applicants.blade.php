<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>


<section>

    <div class="table-container">
        <table>

            <h2 class="applicants-table-header">List of Applied Applicants</h2>

            <!-- Table Columns Names (Attributes) -->
            <tr class="table-row">
                <th class="table-head">ID</th>
                <th class="table-head table-data-justify">First Name</th>
                <th class="table-head table-data-justify">Last Name</th>
                <th class="table-head table-data-justify">Job Applied</th>
                <th class="table-head table-data-justify">Email</th>
                <th class="table-head table-data-justify">Phone</th>
                <th class="table-head table-data-justify">Resume Link</th>
                <th class="table-head table-data-justify">Date Applied</th>
            </tr>

            <!-- Data from the database (Entity) -->
            <?php if($applied_applicants && count($applied_applicants) > 0): ?>
                <?php foreach($applied_applicants as $applied_applicant): ?>
                    <tr class="table-row">
                        <td class="table-data"><?= htmlspecialchars($applied_applicant['job_id']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applied_applicant['firstName']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applied_applicant['lastName']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applied_applicant['jobTitle']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applied_applicant['email']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applied_applicant['phone']) ?></td>
                        <td class="table-data resume_link table-data-justify"><?= htmlspecialchars($applied_applicant['resume_link']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($applied_applicant['datePosted']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="table-row">
                    <td class="table-data">No applicants found </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

</section>

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>