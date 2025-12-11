<?php
    /** @var $imagePost ?\App\Model\ImagePost */
?>

<div class="form-group">
    <label for="imageUrl">imageUrl</label>
    <input type="text" id="imageUrl" name="imagePost[imageUrl]" value="<?= $imagePost ? $imagePost->getImageUrl() : '' ?>">
</div>

<div class="form-group">
    <label for="caption">Caption</label>
    <input type="text" id="caption" name="imagePost[caption]" value="<?= $imagePost ? $imagePost->getCaption() : '' ?>">
</div>

<div class="form-group">
    <label for="content">Content</label>
    <textarea id="content" name="imagePost[content]"><?= $imagePost? $imagePost->getContent() : '' ?></textarea>
</div>

<div class="form-group">
    <label></label>
    <input type="submit" value="Submit">
</div>
