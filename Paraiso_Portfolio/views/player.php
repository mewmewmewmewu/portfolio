<?php
// Icon artwork for the four action buttons (label + SVG path)
$icons = [
    'like'    => ['Like',     '<path d="M12 21s-7.5-4.6-9.5-9.2C1.2 8.6 3 5 6.4 5c2 0 3.6 1.1 5.6 3.2C14 6.1 15.6 5 17.6 5 21 5 22.8 8.6 21.5 11.8 19.5 16.4 12 21 12 21z"/>'],
    'comment' => ['Comment',  '<path d="M4 4h16v12H9l-5 4z"/>'],
    'share'   => ['Share',    '<path d="M4 12v7h16v-7M12 3v12M7 8l5-5 5 5"/>'],
    'fav'     => ['Favorite', '<path d="M12 2l3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21l1.4-7L2 9.3l7-.8z"/>'],
];
?>
<div class="content player" id="player">
  <div class="p-main">
    <div class="p-cover"><?= img($w['image'], 'Cover art') ?></div>
    <div class="p-right">
      <div class="p-top">
        <button class="play" id="playBtn" aria-label="Play or pause">
          <svg class="i-play" viewBox="0 0 24 24"><path d="M6 3l15 9-15 9z"/></svg>
          <svg class="i-pause" viewBox="0 0 24 24"><path d="M5 3h5v18H5zM14 3h5v18h-5z"/></svg>
        </button>
        <div class="p-writer"><?= e($w['writer']) ?></div>
        <div class="p-song"><?= e($w['song']) ?></div>
      </div>
      <div class="viz" id="viz" aria-hidden="true">
        <?php for ($i = 0; $i < 40; $i++): ?><span></span><?php endfor; ?>
      </div>
    </div>
  </div>

  <div class="actions">
    <?php foreach ($icons as $key => [$label, $path]): ?>
      <button class="act" data-do="<?= e($key) ?>" aria-label="<?= e($label) ?>" title="<?= e($label) ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><?= $path ?></svg>
        <span class="count"><?= (int) ($w['counts'][$key] ?? 0) ?></span>
      </button>
    <?php endforeach; ?>
  </div>

  <audio id="audio" src="<?= e($w['audio']) ?>" preload="metadata"></audio>
</div>
