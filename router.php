<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;

// Serve static files with cache headers
$ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
$cacheTypes = ['jpg','jpeg','png','gif','webp','svg','css','js','ico','woff','woff2','ttf','eot'];
if (in_array($ext, $cacheTypes) && file_exists($file)) {
    $mime = [
        'jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif',
        'webp'=>'image/webp','svg'=>'image/svg+xml','css'=>'text/css','js'=>'application/javascript',
        'ico'=>'image/x-icon','woff'=>'font/woff','woff2'=>'font/woff2'
    ];
    header('Content-Type: ' . ($mime[$ext] ?? 'application/octet-stream'));
    header('Cache-Control: public, max-age=31536000, immutable');
    header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
    readfile($file);
    return true;
}

// PHP files
if (file_exists($file) && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
    header('Cache-Control: public, max-age=0, must-revalidate');
    chdir(dirname($file));
    require $file;
    return true;
}

// 404
http_response_code(404);
include __DIR__ . '/404.php';
return true;
