<?php
// web_notifications.php - simple UI for users/managers to view notifications
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/models/Notification.php';

// Ensure session is started when this file is opened directly
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

Auth::handle();
if (!Auth::check()) {
    header('Location: index.php?c=auth&a=login'); exit;
}

$notifModel = new Notification();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_read_id'])) {
        $notifModel->markRead($_POST['mark_read_id']);
    }
    header('Location: web_notifications.php'); exit;
}

// Support quick-links from header: web_notifications.php?mark=ID&goto=DEST_ID&review=REVIEW_ID
if (isset($_GET['mark'])) {
    $markId = intval($_GET['mark']);
    if ($markId) {
        $notifModel->markRead($markId);
    }
    // If a target destination is provided, redirect there (to DestinationsController show)
    if (!empty($_GET['goto']) && is_numeric($_GET['goto'])) {
        $destId = intval($_GET['goto']);
        $redirect = 'index.php?c=destinations&a=show&id=' . $destId;
        if (!empty($_GET['review']) && is_numeric($_GET['review'])) {
            $reviewId = intval($_GET['review']);
            // append anchor for the review if the view supports it
            $redirect .= '#review-' . $reviewId;
        }
        header('Location: ' . $redirect);
        exit;
    }
    // fallback: go back to notifications list
    header('Location: web_notifications.php'); exit;
}

$notes = $notifModel->getByUser(Auth::id());
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Notifications</title>
    <link rel="stylesheet" href="style.css">
    <style>table{border-collapse:collapse;width:100%}td,th{padding:8px;border:1px solid #ddd}</style>
</head>
<body>
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h2>Notifications</h2>
            <div><a href="index.php?c=auth&a=logout">Logout</a></div>
        </div>
        <p><a href="index.php?c=destinations&a=index">Back to App</a></p>
        <?php if (empty($notes)): ?>
            <p>Tidak ada notifikasi.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Waktu</th><th>Pesan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($notes as $n): ?>
                    <tr style="background: <?= $n['is_read'] ? '#fff' : '#eef' ?>">
                        <td><?= htmlspecialchars($n['created_at']) ?></td>
                        <td><?= htmlspecialchars($n['message']) ?></td>
                        <td><?= $n['is_read'] ? 'Read' : 'Unread' ?></td>
                        <td>
                            <?php if (!$n['is_read']): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="mark_read_id" value="<?= $n['id'] ?>">
                                <button>Mark as read</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
