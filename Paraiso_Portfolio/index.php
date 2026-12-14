<?php
/* ==========================================================
   PORTFOLIO – WINDOWS STYLE   (entry point / controller)
   PHP logic only. Content + colors:  config.php
   HTML markup: views/*.php           CSS: assets/style.css
   JS: assets/app.js
   Run locally with:  php -S localhost:8000
   ========================================================== */

define('BASE_PATH', __DIR__);

$config = require BASE_PATH . '/config.php';
require BASE_PATH . '/functions.php';

$colors = $config['colors'];
$site   = $config['site'];

// Build each window: the body view (bullets / picture / lyrics / player)
// is rendered first, then wrapped in the shared window frame.
$windows = [];
foreach ($config['windows'] as $w) {
    $content   = render($w['type'], ['w' => $w]);
    $windows[] = render('window', ['w' => $w, 'logo' => $site['logo'], 'content' => $content]);
}

echo render('layout', compact('site', 'colors', 'windows'));
