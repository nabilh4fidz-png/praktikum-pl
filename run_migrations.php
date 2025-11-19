<?php
// run_migrations.php - safe migration runner for local/dev use (admin-only)
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/core/Auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

Auth::handle();
if (!Auth::hasRole('admin')) {
    http_response_code(403);
    die('403 Forbidden: hanya admin.');
}

$messages = [];
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run'])) {
        // destinations.manager_user_id
        $has = (bool) $pdo->query("SHOW COLUMNS FROM `destinations` LIKE 'manager_user_id'")->rowCount();
        if (!$has) {
            $pdo->exec("ALTER TABLE `destinations` ADD COLUMN `manager_user_id` INT NULL AFTER `district_id`");
            $messages[] = "Added column destinations.manager_user_id";
        } else {
            $messages[] = "Column destinations.manager_user_id already exists, skipped.";
        }

        // destinations.is_verified
        $has = (bool) $pdo->query("SHOW COLUMNS FROM `destinations` LIKE 'is_verified'")->rowCount();
        if (!$has) {
            $pdo->exec("ALTER TABLE `destinations` ADD COLUMN `is_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `manager_user_id`");
            $messages[] = "Added column destinations.is_verified (default 0)";
        } else {
            $messages[] = "Column destinations.is_verified already exists, skipped.";
        }

        // users.is_active
        $has = (bool) $pdo->query("SHOW COLUMNS FROM `users` LIKE 'is_active'")->rowCount();
        if (!$has) {
            $pdo->exec("ALTER TABLE `users` ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT 1 AFTER `role`");
            $messages[] = "Added column users.is_active (default 1)";
        } else {
            $messages[] = "Column users.is_active already exists, skipped.";
        }
    }
} catch (PDOException $e) {
    $messages[] = 'ERROR: ' . $e->getMessage();
}

// show current status of columns
$cols = [];
try {
    $q = $pdo->query("SHOW COLUMNS FROM `destinations` LIKE 'manager_user_id'");
    $cols['destinations.manager_user_id'] = $q->rowCount() > 0 ? 'exists' : 'missing';
    $q = $pdo->query("SHOW COLUMNS FROM `destinations` LIKE 'is_verified'");
    $cols['destinations.is_verified'] = $q->rowCount() > 0 ? 'exists' : 'missing';
    $q = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'is_active'");
    $cols['users.is_active'] = $q->rowCount() > 0 ? 'exists' : 'missing';
} catch (Exception $e) {
    $messages[] = 'ERROR (status check): ' . $e->getMessage();
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Run Migrations (admin)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Run Migrations (Admin)</h2>
        <p>Halaman ini hanya untuk penggunaan lokal/dev. Pastikan backup database sebelum menjalankan.</p>

        <h3>Current status</h3>
        <ul>
            <?php foreach ($cols as $k => $v): ?>
                <li><?= htmlspecialchars($k) ?> : <strong><?= htmlspecialchars($v) ?></strong></li>
            <?php endforeach; ?>
        </ul>

        <?php if (!empty($messages)): ?>
            <h3>Messages</h3>
            <ul>
                <?php foreach ($messages as $m): ?>
                    <li><?= htmlspecialchars($m) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" onsubmit="return confirm('Jalankan migrasi? Pastikan backup database.')">
            <button name="run" value="1">Run migrations (add missing columns)</button>
        </form>

        <p><a href="index.php?c=destinations&a=index">Back to app</a></p>
    </div>
</body>
</html>
