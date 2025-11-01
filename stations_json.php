<?php
require 'config.php';
$stmt = $pdo->query("SELECT name,address,lat,lon,price_super FROM petrol_stations LIMIT 5000");
$rows = $stmt->fetchAll();
header('Content-Type: application/json; charset=utf-8');
echo json_encode($rows);
