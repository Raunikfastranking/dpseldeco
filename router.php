<?php
// Router for the PHP built-in server — emulates the Apache .htaccess rules
// so clean URLs (e.g. /about-us) work locally. Usage: php -S localhost:8000 router.php

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = __DIR__;
$rel  = ltrim($path, '/');

function serve(string $file): bool
{
    $docroot = $GLOBALS['root'];
    $_SERVER['SCRIPT_NAME'] = '/' . basename($file);
    $_SERVER['SCRIPT_FILENAME'] = $file;
    $_SERVER['PHP_SELF'] = '/' . basename($file);
    require $file;
    return true;
}

// Friendly routes from .htaccess
if (preg_match('#^blog/([A-Za-z0-9-]+)/?$#', $rel, $m)) {
    $_GET['slug'] = $_REQUEST['slug'] = $m[1];
    return serve($root . '/detail.php');
}
if (preg_match('#^view/([A-Za-z0-9-]+)/?$#', $rel, $m)) {
    $_GET['slug'] = $_REQUEST['slug'] = $m[1];
    return serve($root . '/detail-view.php');
}
if ($rel === 'home') {
    return serve($root . '/index.php');
}

// Existing file or directory: let the built-in server handle it
$file = $root . '/' . $rel;
if ($rel === '' || file_exists($file)) {
    return false;
}

// Clean URL -> rewrite to matching .php file
if (file_exists($file . '.php')) {
    return serve($file . '.php');
}

// 404
http_response_code(404);
if (file_exists($root . '/404.php')) {
    return serve($root . '/404.php');
}
return false;
