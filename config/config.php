<?php
declare(strict_types=1);

define('APP_NAME', 'Sistem Informasi Dagri HMSI ITK');
$baseUrl = PHP_SAPI === 'cli'
    ? '/Tubes-PL-Basdat-kelompok11/public'
    : rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
define('BASE_URL', $baseUrl);
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'db_dagri_hmsi');
define('DB_USER', 'root');
define('DB_PASS', '');
date_default_timezone_set('Asia/Makassar');
