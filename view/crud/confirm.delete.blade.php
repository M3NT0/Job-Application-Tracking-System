<?php 
    require __DIR__ . '/../partials/head.blade.php';
    require __DIR__ . '/../partials/nav.blade.php';
?>

<section class="err-view">
    <div class="err-view-container">
        <form method="POST" class="form">

            <h2>Are you sure, you want to delete this id? <?= htmlspecialchars(trim($id))?></h2>

            <div class="apply-button">
                <button type="submit" name="confirm" value="yes">Yes</button>
                <a href="<?= baseUrl()?>/admin/erd">No</a>
            </div>
        </form>
    </div>
</section>

<?php 
    require __DIR__ . '/../partials/script.blade.php';
?>