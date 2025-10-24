<?php
// 1) Set a test cookie for the /blog path (Secure+HttpOnly)
setcookie('mw_test_cookie', 'ok', time()+3600, '/blog/', 'marketplace.miningwatchdog.com', true, true);

// 2) Load WP to read siteurl/home
require __DIR__ . '/wp-load.php';
$home    = get_option('home');
$siteurl = get_option('siteurl');

// 3) Print what we see
header('Content-Type: text/plain');
echo "NOW: " . gmdate('c') . "\n";
echo "HOME: " . $home . "\n";
echo "SITEURL: " . $siteurl . "\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? '') . "\n";
echo "HTTPS: " . (isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : 'not-set') . "\n";
echo "X_FORWARDED_PROTO: " . ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'not-set') . "\n";
echo "COOKIE test (this request): " . (isset($_COOKIE['mw_test_cookie']) ? $_COOKIE['mw_test_cookie'] : 'NOT PRESENT YET') . "\n";
