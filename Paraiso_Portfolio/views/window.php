<?php /* Shared window frame: header bar + the body view passed in as $content */ ?>
<section class="win <?= e($w['class'] ?? '') ?>" id="<?= e($w['id']) ?>">
  <header class="bar">
    <span class="logo"><?= img($logo, 'logo') ?></span>
    <h2><?= e($w['title']) ?></h2>
    <div class="ctrls">
      <span class="ic" aria-hidden="true">
        <svg viewBox="0 0 12 12"><rect x="2" y="8" width="8" height="2"/></svg></span>
      <span class="ic" aria-hidden="true">
        <svg viewBox="0 0 12 12"><rect x="2" y="2" width="8" height="8" fill="none" stroke="#000" stroke-width="1.6"/></svg></span>
      <span class="ic" aria-hidden="true">
        <svg viewBox="0 0 12 12"><path d="M2 2l8 8M10 2l-8 8" stroke="#000" stroke-width="1.8"/></svg></span>
    </div>
  </header>
  <?= $content ?>
</section>
