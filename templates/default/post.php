<?php
use Vasil\Turshija\Helpers\Photo;

$sizes = $sizes ?? [];
$imgSize = function (string $src) use ($sizes) {
    $size = $sizes[$src] ?? null;
    return $size ? ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '';
};
?>
<div class="blog-post">
    <h1 class="section-title"><?= htmlspecialchars($title ?? '') ?></h1>
    <div class="section-line"></div>
    <?= $post ?>
    <?php if (!empty($photos)) { ?>
        <div class="photos">
            <?php foreach ($photos as $src) { ?>
                <?php $alt = Photo::alt(rawurldecode(basename($src))); ?>
                <a href="<?= htmlspecialchars($src) ?>" target="_blank" rel="noopener"<?= $alt === '' ? ' aria-label="Open photo in a new tab"' : '' ?>><img src="<?= htmlspecialchars($src) ?>"<?= $imgSize($src) ?> alt="<?= htmlspecialchars($alt) ?>" loading="lazy" /></a>
            <?php } ?>
        </div>
    <?php } ?>
</div>
