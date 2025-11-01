<?php
// trigger_update.php
// Simple endpoint to trigger an update from the browser (POST). Logs results.
// No auth included; consider protecting this in production.

$root = __DIR__ . DIRECTORY_SEPARATOR;
$logFile = $root . 'logs' . DIRECTORY_SEPARATOR . 'update_log.txt';

function log_msg($s) {
    global $logFile;
    $t = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$t] " . $s . PHP_EOL, FILE_APPEND);
}

// Only allow POST to trigger update
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST required']);
    exit;
}

log_msg('Manual trigger_update called from ' . ($_SERVER['REMOTE_ADDR'] ?? 'cli'));

ob_start();
try {
    include $root . 'load_fuel_prices.php';
    $out1 = ob_get_clean();
} catch (Throwable $e) {
    $out1 = 'Error: ' . $e->getMessage();
}

log_msg("Manual load_fuel_prices output:\\n" . trim($out1));

ob_start();
try {
    include $root . 'load_stations.php';
    $out2 = ob_get_clean();
} catch (Throwable $e) {
    $out2 = 'Error: ' . $e->getMessage();
}

log_msg("Manual load_stations output:\\n" . trim($out2));
log_msg('Manual trigger_update completed.');

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['ok' => true, 'fuel' => $out1, 'stations' => $out2]);
