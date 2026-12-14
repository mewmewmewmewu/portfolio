<?php
/**
 * Variables passed in by render() in functions.php:
 * @var array $site       Site settings from config.php
 * @var array $colors     Colors from config.php
 * @var string[] $windows Rendered HTML for each window
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($site['title']) ?></title>
<style>
  /* Colors come from config.php; everything else is in assets/style.css */
  :root {
    --page: <?= e($colors['page']) ?>;
    --header: <?= e($colors['header']) ?>;
    --body: <?= e($colors['body']) ?>;
    --border: <?= e($colors['border']) ?>;
    --icon-box: <?= e($colors['icon_box']) ?>;
    --outline: <?= e($colors['outline']) ?>;
    --text: <?= e($colors['text']) ?>;
  }
</style>
<link rel="stylesheet" href="assets/style.css">
<?php if (!empty($site['background'])): ?>
<style>
  /* Page background photo. This sits AFTER style.css so it wins, and the path
     is relative to index.php (same as the other images in config.php). */
  body { background: var(--page) url('<?= e($site['background']) ?>') center / cover fixed; }
</style>
<?php endif; ?>
</head>
<body>
<main class="desktop">
<?php foreach ($windows as $html) echo $html; ?>
</main>
<script src="assets/app.js"></script>
</body>
</html>
