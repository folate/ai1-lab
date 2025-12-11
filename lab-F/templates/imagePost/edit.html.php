<?php

/** @var \App\Model\ImagePost $imagePost */
/** @var \App\Service\Router $router */

$title = "Edit ImagePost {$imagePost->getCaption()} ({$imagePost->getId()})";
$bodyClass = "edit";

ob_start(); ?>
    <h1><?= $title ?></h1>
    <form action="<?= $router->generatePath('imagePost-edit') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
        <input type="hidden" name="action" value="imagePost-edit">
        <input type="hidden" name="id" value="<?= $imagePost->getId() ?>">
    </form>

    <ul class="action-list">
        <li>
            <a href="<?= $router->generatePath('imagePost-index') ?>">Back to list</a></li>
        <li>
            <form action="<?= $router->generatePath('imagePost-delete') ?>" method="post">
                <input type="submit" value="Delete" onclick="return confirm('Are you sure?')">
                <input type="hidden" name="action" value="imagePost-delete">
                <input type="hidden" name="id" value="<?= $imagePost->getId() ?>">
            </form>
        </li>
    </ul>

<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
