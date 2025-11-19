<?php
// debug_destinations.php - quick debug info for destinations/users/categories
require_once __DIR__ . '/app/config/database.php';

header('Content-Type: text/plain; charset=utf-8');

echo "Debug Destinations\n";
echo "==================\n";

if (!isset($pdo)) {
    echo "PDO tidak tersedia. Periksa app/config/database.php\n";
    exit;
}

// total
$total = $pdo->query("SELECT COUNT(*) AS total FROM destinations WHERE deleted_at IS NULL")->fetch();
echo "Total destinations (not deleted): " . ($total['total'] ?? '0') . "\n\n";

// show sample 20
$rows = $pdo->query("SELECT id, name, manager_user_id, is_verified, created_at FROM destinations WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT 20")->fetchAll();
if (empty($rows)) {
    echo "Tidak ada destinasi (baris kosong).\n";
} else {
    foreach ($rows as $r) {
        echo sprintf("id=%s | name=%s | manager_user_id=%s | is_verified=%s | created_at=%s\n",
            $r['id'], $r['name'], $r['manager_user_id'] ?? 'NULL', $r['is_verified'] ?? 'NULL', $r['created_at'] ?? 'NULL'
        );
    }
}

echo "\nManagers (sample)\n";
$mgrs = $pdo->query("SELECT id,name,email,role FROM users WHERE role='manager' LIMIT 20")->fetchAll();
foreach ($mgrs as $m) {
    echo sprintf("id=%s | %s <%s>\n", $m['id'], $m['name'], $m['email']);
}

echo "\nCategories (all)\n";
$cats = $pdo->query("SELECT id,name FROM categories ORDER BY id")->fetchAll();
foreach ($cats as $c) {
    echo sprintf("id=%s | %s\n", $c['id'], $c['name']);
}

echo "\nDone. Open this file in browser: /prakplweek6/debug_destinations.php\n";

?>
