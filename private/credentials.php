<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$env = parse_ini_file('.env');

$server = $env['DB_HOST'];
$name = $env['DB_USER'];
$pass = $env['DB_PASS'];
$db = $env['DB_NAME'];
?>