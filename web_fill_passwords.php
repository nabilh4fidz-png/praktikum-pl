<?php
// web_fill_passwords.php
// Web UI to set a password for all users with empty/null password.
require_once __DIR__ . '/app/config/database.php';
if (!isset($pdo)) {
    die('PDO connection not found. Check app/config/database.php');
}

$info = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($password === '') {
        $info = 'Password tidak boleh kosong.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE password IS NULL OR password = ''");
        $stmt->execute([$hash]);
        $count = $stmt->rowCount();
        $info = "Selesai: $count user diperbarui dengan password yang diberikan. Password yang digunakan: <strong>" . htmlspecialchars($password) . "</strong>";
    }
}

// Count missing
$c = $pdo->query("SELECT COUNT(*) as cnt FROM users WHERE password IS NULL OR password = ''")->fetch(PDO::FETCH_ASSOC);
$missing = (int)($c['cnt'] ?? 0);
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fill Empty Passwords</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}input{padding:8px;width:300px}button{padding:8px 12px}</style>
</head>
<body>
    <h2>Fill Empty Passwords</h2>
    <p>Jumlah user dengan password kosong: <strong><?= $missing ?></strong></p>
    <form method="post">
        <label>Masukkan password yang akan di-set untuk user yang kosong</label><br>
        <input type="text" name="password" placeholder="password123" value="password123"><br><br>
        <button type="submit">Set Password untuk Semua yang Kosong</button>
    </form>
    <?php if ($info): ?>
        <hr>
        <div><?= $info ?></div>
    <?php endif; ?>

    <hr>
    <p><a href="web_test_login.php">Back to Test Login</a></p>
</body>
</html>