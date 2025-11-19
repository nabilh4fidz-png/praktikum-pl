<?php
// web_manage_users.php - simple admin UI to manage users (activate/deactivate)
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/core/Auth.php';

// Ensure session is started when this file is opened directly
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Quick auth check: only admin can access
Auth::handle();
if (!Auth::hasRole('admin')) {
    die('403 Forbidden: hanya admin.');
}

// Actions: activate / deactivate / delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    if ($id) {
        // detect if is_active column exists once
        $hasIsActive = false;
        if (isset($pdo)) {
            $colRes = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_active'");
            if ($colRes && $colRes->rowCount() > 0) {
                $hasIsActive = true;
            }
        }

        if ($action === 'activate' && $hasIsActive) {
            $stmt = $pdo->prepare('UPDATE users SET is_active = 1 WHERE id = ?');
            $stmt->execute([$id]);
        } elseif ($action === 'deactivate' && $hasIsActive) {
            $stmt = $pdo->prepare('UPDATE users SET is_active = 0 WHERE id = ?');
            $stmt->execute([$id]);
        } elseif ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$id]);
        }
    }
    header('Location: web_manage_users.php');
    exit;
}

// Load users; if is_active column doesn't exist, treat everyone as active by default
$hasIsActive = false;
$users = [];
if (isset($pdo)) {
    $colRes = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_active'");
    if ($colRes && $colRes->rowCount() > 0) {
        $hasIsActive = true;
    }

    if ($hasIsActive) {
        $users = $pdo->query('SELECT id,name,email,role,is_active FROM users ORDER BY id DESC')->fetchAll();
    } else {
        $users = $pdo->query('SELECT id,name,email,role FROM users ORDER BY id DESC')->fetchAll();
        // add default is_active = 1 for compatibility with UI
        foreach ($users as &$u) {
            $u['is_active'] = 1;
        }
        unset($u);
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
    <style>table{border-collapse:collapse;width:100%}td,th{padding:8px;border:1px solid #ddd}</style>
</head>
<body>
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h2>Manage Users (Admin)</h2>
            <div><a href="index.php?c=auth&a=logout">Logout</a></div>
        </div>
        <p><a href="index.php?c=destinations&a=index">Back to App</a></p>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['id']) ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['role']) ?></td>
                    <td><?= $u['is_active'] ? 'Yes' : 'No' ?></td>
                    <td>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <?php if ($u['is_active']): ?>
                                <button name="action" value="deactivate">Deactivate</button>
                            <?php else: ?>
                                <button name="action" value="activate">Activate</button>
                            <?php endif; ?>
                        </form>
                        <form method="post" style="display:inline" onsubmit="return confirm('Delete user?')">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button name="action" value="delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
