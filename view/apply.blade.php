<?php 
    require 'partials/head.blade.php';
    require 'partials/nav.blade.php';
?>

<section class="apply-container">

    <div class="apply-image">
        <img src="assets/images/apply.png" alt="Apply Now Image">
    </div>

    <div class="apply-form">

        <form method="POST" class="form">

            <div class="input-wrapper">
                <label for="first-name">First Name: </label>
                <input 
                    type="text" 
                    name="first-name" 
                    id="first-name" 
                    placeholder="Lloyd" 
                    class="bordered-input" 
                    required
                />
            </div>

            <div class="input-wrapper">
                <label for="last-name">Last Name: </label>
                <input 
                    type="text" 
                    name="last-name" 
                    id="last-name" 
                    placeholder="Frontera" 
                    class="bordered-input" 
                    required
                />
            </div>

            <div class="input-wrapper">
                <label for="email">Email: </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    placeholder="lloydfrontera@gmail.com" 
                    class="bordered-input" 
                    required
                />
            </div>

            <div class="input-wrapper">
                <label for="phone">Phone: </label>
                <input 
                    type="tel" 
                    name="phone" 
                    pattern="[0-9]{11}" 
                    id="phone" 
                    placeholder="09662331478" 
                    class="bordered-input" 
                    required
                />
            </div>

            <div class="input-wrapper">
                <label for="upload-link">Upload Resume: </label>
                <input 
                    type="text" 
                    name="upload-link" 
                    id="upload-link" 
                    placeholder="Upload links here (e.g, Google Drive, OneDrive)" 
                    class="bordered-input" 
                    required
                />
            </div>

            <!-- Success Handler Renderer -->
            <?php if (isset($_SESSION['success'])): ?>
                <p class="error" style="color: #45ec45; margin: 5px;"><?= $_SESSION['success'] ?></p>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <!-- Error Handler Renderer -->
            <?php if (isset($_SESSION['silent_error_message'])): ?>
                <p class="error" style="color: red; margin:0;"><?= $_SESSION['silent_error_message'] ?></p>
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

<div class="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">↑</div>

<?php 
    require 'partials/script.blade.php';
?>