<?php $hasPic = !empty($w['image']); ?>
<div class="content bullets <?= $hasPic ? 'with-pic' : '' ?>">
  <ul>
    <?php foreach ($w['bullets'] as $b): ?>
      <li><?= e($b) ?></li>
    <?php endforeach; ?>
  </ul>
  <?php if ($hasPic): ?>
    <div class="side-pic"><?= img($w['image'], $w['title']) ?></div>
  <?php endif; ?>
</div>
