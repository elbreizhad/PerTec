<?php
// Serveur de test : reproduit les URL sans extension du .htaccess.
$root = dirname(__DIR__) . '/site-html';
$u = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($u !== '/' && is_file($root . $u)) return false;
foreach ([$root . rtrim($u, '/') . '.php', $root . rtrim($u, '/') . '/index.php'] as $c) {
    if (is_file($c)) { chdir(dirname($c)); $_SERVER['SCRIPT_NAME'] = substr($c, strlen($root)); require $c; return true; }
}
http_response_code(404);
echo '404';
