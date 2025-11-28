<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>

<section class="admin-form-container">
    <div class="admin-form">

        <form method="POST" class="admin">

            <div class="input-wrapper">
                <label for="key">Enter Admin Key:</label>
                <input 
                    type="password" 
                    name="key" 
                    id="key" 
                    placeholder="Enter secret key" 
                    class="bordered-input" 
                    required
                />
            </div>

            <!-- Error Handler Renderer -->
            <?php if (isset($_SESSION['silent_error_message'])): ?>
                <p class="error" style="color: red; margin: 5px;"><?= $_SESSION['silent_error_message'] ?></p>
                <?php unset($_SESSION['silent_error_message']); ?>
            <?php endif; ?>
            
            <!-- Csrf token, use for safe submitting -->
            <?= Csrf::getHiddenInput() ?>

            <div class="admin-button">
                <button type="submit">Submit</button>
            </div>

        </form>

    </div>
</section>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>