<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>


<section>

    <div class="table-container">
        <table>

            <h2 class="applicants-table-header">List of Total Application in each JobPost</h2>

            <tr class="table-row">
                <th class="table-head table-data-justify">Job Title</th>
                <th class="table-head table-data-justify">Company</th>
                <th class="table-head">Total Applicants</th>
            </tr>

            <?php if($jobApplications && count($jobApplications) > 0): ?>
                <?php foreach($jobApplications as $jobApplication): ?>
                    <tr class="table-row">
                        <td class="table-data table-data-justify"><?= htmlspecialchars($jobApplication['jobTitle']) ?></td>
                        <td class="table-data table-data-justify"><?= htmlspecialchars($jobApplication['company']) ?></td>
                        <td class="table-data"><?= htmlspecialchars($jobApplication['Number_of_Applicant']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="table-row">
                    <td class="table-data">No application summary yet </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

</section>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>