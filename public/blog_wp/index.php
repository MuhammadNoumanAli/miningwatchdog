<?php
/**
 * Front to the WordPress application (physical install folder).
 * We redirect humans who hit this path to the pretty URL at /blog/,
 * but we DO NOT redirect wp-admin/wp-login/xmlrpc calls.
 */

$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
$is_admin_call = (strpos($uri, '/wp-admin') !== false) 
              || (strpos($uri, '/wp-login.php') !== false) 
              || (strpos($uri, '/xmlrpc.php') !== false);

if (!$is_admin_call) {
    // Canonical redirect to the public blog URL
    header('Location: https://marketplace.miningwatchdog.com/blog/', true, 301);
    exit;
}

// Normal WP front controller (kept for admin and internal calls)
define('WP_USE_THEMES', true);
require __DIR__ . '/wp-blog-header.php';

