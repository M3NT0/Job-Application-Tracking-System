<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>


<section class="admin-form-container">
    <div class="add-form">
        <form method="POST" class="form">

            <div class="input-wrapper">
                <label for="applicant-name">Applicant Name:</label>
                <input type="text" name="applicant-name" id="applicant-name" placeholder="Lloyd Frontera" class="bordered-input" required>
            </div>

            <div class="input-wrapper">
                <label for="jobTitle">Job Title:</label>
                <input type="text" name="jobTitle" id="jobTitle" placeholder="Software Engineer" class="bordered-input" required>
            </div>

            <!-- Success Handler Renderer -->
            <?php if (isset($_SESSION['success'])): ?>
                <p class="error" style="color: #45ec45; margin: 5px;"><?= $_SESSION['success'] ?></p>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <!-- Error Handler Renderer -->
            <?php if (isset($_SESSION['silent_error_message'])): ?>
                <p class="error" style="color: red; margin: 5px;"><?= $_SESSION['silent_error_message'] ?></p>
                <?php unset($_SESSION['silent_error_message']); ?>
            <?php endif; ?>
            
            <!-- Csrf token, for safe submitting -->
            <?= Csrf::getHiddenInput() ?>

            <div class="apply-button">
                <button type="submit">Submit</button>
            </div>

        </form>
    </div>
</section>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>