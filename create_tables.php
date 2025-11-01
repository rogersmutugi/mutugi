<?php
require 'config.php';
$sql = file_get_contents(__DIR__.'/create_tables.sql');
$pdo->exec($sql);
echo "Tables created/verified.\n";
