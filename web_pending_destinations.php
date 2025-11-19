<?php
// web_pending_destinations.php - admin UI to list & approve pending destinations
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/core/Auth.php';

// Ensure session is started when this file is opened directly
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

Auth::handle();
if (!Auth::hasRole('admin')) {
    die('403 Forbidden: hanya admin.');
}

// Check if is_verified column exists
$hasIsVerified = (bool)($pdo->query("SHOW COLUMNS FROM destinations LIKE 'is_verified'")->rowCount());

if (!$hasIsVerified) {
    echo "Kolom 'is_verified' tidak ditemukan di tabel destinations. Tambahkan kolom dulu lewat migration/SQL sebelum menggunakan halaman ini.";
    exit;
}

$sql = "SELECT d.*, c.name as category_name, dt.name as district_name
        FROM destinations d
        JOIN categories c ON d.category_id = c.id
        JOIN districts dt ON d.district_id = dt.id
        WHERE d.deleted_at IS NULL AND d.is_verified = 0
        ORDER BY d.created_at DESC";
$pending = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pending Destinations</title>
    <link rel="stylesheet" href="style.css">
    <style>table{border-collapse:collapse;width:100%}td,th{padding:8px;border:1px solid #ddd}</style>
</head>
<body>
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h2>Pending Destinations (Admin)</h2>
            <div><a href="index.php?c=auth&a=logout">Logout</a></div>
        </div>
        <p><a href="index.php?c=destinations&a=index">Back to App</a></p>
        <?php if (empty($pending)): ?>
            <p>Tidak ada destinasi yang menunggu persetujuan.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Distrik</th><th>Manager</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($pending as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['id']) ?></td>
                        <td><?= htmlspecialchars($d['name']) ?></td>
                        <td><?= htmlspecialchars($d['category_name']) ?></td>
                        <td><?= htmlspecialchars($d['district_name']) ?></td>
                        <td><?= htmlspecialchars($d['manager_user_id'] ?? '-') ?></td>
                        <td>
                            <a href="index.php?c=destinations&a=show&id=<?= $d['id'] ?>">View</a>
                            &nbsp;|&nbsp;
                            <a href="index.php?c=destinations&a=approve&id=<?= $d['id'] ?>" onclick="return confirm('Approve destinasi ini?')">Approve</a>
                            &nbsp;|&nbsp;
                            <a href="index.php?c=destinations&a=delete&id=<?= $d['id'] ?>" onclick="return confirm('Hapus destinasi ini?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
