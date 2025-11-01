<?php
// auto_update.php
// Run daily (cron/task scheduler). It will include the loader scripts and capture output to logs.
// Designed to be run from CLI: `php auto_update.php` or by scheduler pointing to PHP CLI.

$root = __DIR__ . DIRECTORY_SEPARATOR;
$logFile = $root . 'logs' . DIRECTORY_SEPARATOR . 'update_log.txt';

function log_msg($s) {
    global $logFile;
    $t = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$t] " . $s . PHP_EOL, FILE_APPEND);
}

log_msg('Starting auto_update run.');

// Run load_fuel_prices.php and capture output
try {
    ob_start();
    include $root . 'load_fuel_prices.php';
    $out = ob_get_clean();
    log_msg("load_fuel_prices output:\\n" . trim($out));
} catch (Throwable $e) {
    log_msg("load_fuel_prices error: " . $e->getMessage());
}

// Run load_stations.php and capture output
try {
    ob_start();
    include $root . 'load_stations.php';
    $out2 = ob_get_clean();
    log_msg("load_stations output:\\n" . trim($out2));
} catch (Throwable $e) {
    log_msg("load_stations error: " . $e->getMessage());
}

log_msg('Completed auto_update run.');
echo "Auto-update completed. See logs/update_log.txt for details.\n";
