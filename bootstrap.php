<?php
/**
 * Shared bootstrap file
 */

// Set the error reporting level
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

// Define path constants
define('CRAFT_BASE_PATH', __DIR__);
define('CRAFT_VENDOR_PATH', CRAFT_BASE_PATH . '/vendor');

// Load Composer's autoloader
require_once CRAFT_VENDOR_PATH . '/autoload.php';

// Add MySQL bin directory to PATH for database backups
// Check for MySQL installation in common locations
$mysqlBinPath = null;
$possiblePaths = [
    getenv('MYSQL_BIN_PATH'), // Allow override via environment variable
    '/usr/local/mysql-8.2.0-macos13-arm64/bin',
    '/usr/local/mysql/bin',
    '/opt/homebrew/opt/mysql/bin',
    '/usr/local/bin',
];

foreach ($possiblePaths as $path) {
    if ($path && is_dir($path) && is_executable($path . '/mysqldump')) {
        $mysqlBinPath = $path;
        break;
    }
}

if ($mysqlBinPath && !str_contains(getenv('PATH') ?: '', $mysqlBinPath)) {
    $currentPath = getenv('PATH') ?: '';
    putenv('PATH=' . $mysqlBinPath . ':' . $currentPath);
    $_ENV['PATH'] = $mysqlBinPath . ':' . $currentPath;
    $_SERVER['PATH'] = $mysqlBinPath . ':' . $currentPath;
}

// Load dotenv?
if (class_exists(Dotenv\Dotenv::class)) {
    // By default, this will allow .env file values to override environment variables
    // with matching names. Use `createUnsafeImmutable` to disable this.
    Dotenv\Dotenv::createUnsafeMutable(CRAFT_BASE_PATH)->safeLoad();
}
