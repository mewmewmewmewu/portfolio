<?php
/* Helper functions. No page markup lives here except the image placeholder. */

// Escape text for safe output in HTML.
function e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// Shows the image if the file exists, otherwise a labelled placeholder box.
function img($path, $alt = '') {
    if ($path && file_exists(BASE_PATH . '/' . $path)) {
        return '<img src="' . e($path) . '" alt="' . e($alt) . '">';
    }
    return '<div class="ph" role="img" aria-label="Image placeholder">Replace image<br><small>' . e($path) . '</small></div>';
}

// Renders views/<name>.php with the given variables and returns the HTML as a string.
function render($view, array $vars = []) {
    extract($vars, EXTR_SKIP);
    ob_start();
    include BASE_PATH . '/views/' . $view . '.php';
    return ob_get_clean();
}
