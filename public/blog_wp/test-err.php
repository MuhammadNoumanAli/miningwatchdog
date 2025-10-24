<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "STEP A: trying to load wp-config.php<br>";
require __DIR__ . '/wp-config.php';
echo "OK: wp-config loaded<br>";

echo "STEP B: trying to load WordPress core (wp-load.php)<br>";
require __DIR__ . '/wp-load.php';
echo "OK: wp core loaded<br>";
