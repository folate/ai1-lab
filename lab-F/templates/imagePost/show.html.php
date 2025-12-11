<?php

/** @var \App\Model\ImagePost $imagePost */
/** @var \App\Service\Router $router */

$title = "{$imagePost->getCaption()} ({$imagePost->getId()})";
$bodyClass = 'show';

ob_start(); ?>
    <img src="<?= $imagePost->getImageUrl();?>"alt="image">
    <h1><?= $imagePost->getCaption() ?></h1>
    <article>
        <?= $imagePost->getContent();?>
    </article>

    <ul class="action-list">
        <li> <a href="<?= $router->generatePath('imagePost-index') ?>">Back to list</a></li>
        <li><a href="<?= $router->generatePath('imagePost-edit', ['id'=> $imagePost->getId()]) ?>">Edit</a></li>
    </ul>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
