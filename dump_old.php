<?php
$db = new PDO('sqlite:C:/laragon/www/project_pemograman/database/toko.sqlite');
foreach (['categories', 'users', 'products'] as $table) {
    echo "=== $table ===\n";
    foreach ($db->query("SELECT * FROM $table") as $row) {
        echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
    }
}
