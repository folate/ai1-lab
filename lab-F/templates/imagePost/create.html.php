<?php

/** @var \App\Model\ImagePost $imagePost */
/** @var \App\Service\Router $router */

$title = 'Create ImagePost';
$bodyClass = "edit";

ob_start(); ?>
    <h1>Create ImagePost</h1>
    <form action="<?= $router->generatePath('imagePost-create') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
        <input type="hidden" name="action" value="imagePost-create">
    </form>

    <a href="<?= $router->generatePath('imagePost-index') ?>">Back to list</a>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
