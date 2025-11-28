<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>

<section class="job-post-container">
    <div class="job-post-form">
        <form method="POST" class="job-post">

            <div class="input-wrapper">
                <label for="jobTitle">Job Title</label>
                <input 
                    type="text" 
                    name="jobTitle" 
                    id="jobTitle" 
                    value="<?= htmlspecialchars($read['jobTitle'])?>" 
                    class="bordered-input" 
                    required
                />
            </div>

            <div class="input-wrapper">
                <label for="company">Company Id:</label>
                <input 
                    type="text" 
                    name="company" 
                    id="company" 
                    value="<?= htmlspecialchars($read['company_id'])?>" 
                    class="bordered-input" 
                    required
                />
            </div>

            <div class="input-wrapper">
                <label for="category">Category Id:</label>
                <input 
                    type="text" 
                    name="category" 
                    id="category" 
                    value="<?= htmlspecialchars($read['category_id'])?>" 
                    class="bordered-input" 
                    required
                />
            </div>

            <div class="input-wrapper">
                <label for="description">Description:</label>
                <textarea 
                    name="description" 
                    id="description" 
                    class="bordered-input" 
                    required
                ><?= htmlspecialchars($read['description'])?></textarea>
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

            <div class="job-post-button">
                <button type="submit">Submit</button>
            </div>

        </form>
    </div>
</section>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>