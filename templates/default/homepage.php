<?php
use Vasil\Turshija\Helpers\Photo;

// Photos near the top are visible on load, so they shouldn't wait for lazy loading.
$eagerPhotos = 8;
$sizes = $sizes ?? [];
$imgSize = function (string $src) use ($sizes) {
    $size = $sizes[$src] ?? null;
    return $size ? ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '';
};
?>
<div class="homepage">
    <ul>
        <?php foreach ($posts as $p) { ?>
            <li>
                <a href="<?= htmlspecialchars($p->getUrl()) ?>"><small>[<?= htmlspecialchars($p->getDisplayDate()) ?>]</small><?= htmlspecialchars($p->getProp('title') ?? '') ?></a>
                <?php if ($p->getPhotos()) { ?>
                    <a class="post-photos" href="<?= htmlspecialchars($p->getUrl()) ?>" aria-label="<?= htmlspecialchars('Photos from ' . ($p->getProp('title') ?? '')) ?>">
                        <?php foreach ($p->getPhotos() as $name) { ?>
                            <?php $thumb = '/assets/photos/thumbs/' . rawurlencode($name); ?>
                            <img src="<?= htmlspecialchars($thumb) ?>"<?= $imgSize($thumb) ?> alt="<?= htmlspecialchars(Photo::alt($name)) ?>" />
                        <?php } ?>
                    </a>
                <?php } ?>
            </li>
        <?php } ?>
    </ul>
    <?php if (!empty($photos)) { ?>
        <div class="photos">
            <?php foreach ($photos as $i => $name) { ?>
                <?php $thumb = '/assets/photos/thumbs/' . rawurlencode($name); ?>
                <?php $alt = Photo::alt($name); ?>
                <a href="<?= htmlspecialchars('/assets/photos/' . rawurlencode($name)) ?>" target="_blank" rel="noopener"<?= $alt === '' ? ' aria-label="Open photo in a new tab"' : '' ?>><img src="<?= htmlspecialchars($thumb) ?>"<?= $imgSize($thumb) ?> alt="<?= htmlspecialchars($alt) ?>"<?= $i < $eagerPhotos ? '' : ' loading="lazy"' ?> /></a>
            <?php } ?>
        </div>
    <?php } ?>
</div>
