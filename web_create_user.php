<?php
// web_create_user.php
// Web UI to create or update a single user (hashes password)
require_once __DIR__ . '/app/config/database.php';
if (!isset($pdo)) {
    die('PDO connection not found. Check app/config/database.php');
}

// Allow prefilling role via query string (e.g., ?role=manager)
$info = '';
$prefillRole = isset($_GET['role']) ? $_GET['role'] : 'user';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = trim($_POST['role'] ?? 'user');

    if ($name === '' || $email === '' || $password === '') {
        $info = 'Name, email, dan password wajib diisi.';
    } else {
    // check existing
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        if ($u) {
            $up = $pdo->prepare('UPDATE users SET name = ?, phone = ?, password = ?, role = ? WHERE email = ?');
            $up->execute([$name, $phone, $hash, $role, $email]);
            $info = "User updated: $email (password changed).";
        } else {
                // If users table has is_active column, set inactive for manager registration
                $cols = ['name','email','phone','password','role'];
                $vals = [$name,$email,$phone,$hash,$role];
                $hasIsActive = (bool)($pdo->query("SHOW COLUMNS FROM users LIKE 'is_active'")->rowCount());
                if ($role === 'manager' && $hasIsActive) {
                    $cols[] = 'is_active';
                    $vals[] = 0; // pending activation
                }
                $placeholders = implode(',', array_fill(0, count($cols), '?'));
                $colList = implode(',', $cols);
                $ins = $pdo->prepare("INSERT INTO users ($colList) VALUES ($placeholders)");
                $ins->execute($vals);
            $info = "User created: $email";
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create / Update User</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}input{padding:8px;width:320px}button{padding:8px 12px}</style>
</head>
<body>
    <h2>Create / Update User</h2>
    <form method="post">
        <label>Name</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? 'Budi') ?>"><br>
        <label>Email</label><br>
        <input type="text" name="email" value="<?= htmlspecialchars($_POST['email'] ?? 'budi@gmail.com') ?>"><br>
        <label>Phone</label><br>
        <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '08123456789') ?>"><br>
        <label>Password</label><br>
        <input type="text" name="password" value="<?= htmlspecialchars($_POST['password'] ?? 'password123') ?>"><br>
        <label>Role</label><br>
        <select name="role">
            <option value="user" <?= ($prefillRole === 'user') ? 'selected' : '' ?>>User (Pengunjung)</option>
            <option value="manager" <?= ($prefillRole === 'manager') ? 'selected' : '' ?>>Manager (Pengelola)</option>
        </select>
        <p style="font-size:0.9em;color:#666;">Catatan: Akun Manager akan diserahkan ke Admin untuk verifikasi jika diperlukan.</p>
        <br>
        <button type="submit">Create / Update</button>
    </form>

    <?php if ($info): ?>
        <hr>
        <div><?= $info ?></div>
    <?php endif; ?>

    <hr>
    <p><a href="web_test_login.php">Back to Test Login</a></p>
</body>
</html>