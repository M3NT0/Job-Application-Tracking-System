<?php require __DIR__ . '/../partials/head.blade.php'?>

    <section class="err-view">

        <div class="err-view-container">

            <h1><?= $errorCode ?></h1>
            <h2 style="color: #fff; margin:0;"><?= $_SESSION['error_message']?></h2>
            <a href="<?= baseUrl()?>/">← Go back</a>

        </div>

    </section>

<?php require __DIR__ . '/../partials/head.blade.php'?>

