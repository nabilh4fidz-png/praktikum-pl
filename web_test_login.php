<?php
// web_test_login.php
// Small web UI to test a user's password verification via browser.
require_once __DIR__ . '/app/config/database.php';
if (!isset($pdo)) {
    die('PDO connection not found. Check app/config/database.php');
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, email, password FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $msg = "User with email '$email' not found.";
    } else {
        $pw = $user['password'];
        $pw_len = $pw === null ? 'NULL' : strlen($pw);
        $pw_sample = $pw === null ? 'NULL' : htmlspecialchars(substr($pw,0,60));
        $verified = ($pw !== null && $pw !== '' && password_verify($password, $pw));

        $msg = "Found user id={$user['id']}, email={$user['email']}<br>";
        $msg .= "Password length: $pw_len <br>";
        $msg .= "Password sample: $pw_sample <br>";
        $msg .= "Verification: " . ($verified ? '<strong style=\"color:green\">MATCH</strong>' : '<strong style=\"color:red\">NO MATCH</strong>') . "<br>";

        if ($pw === null || $pw === '') {
            $msg .= "<em>Note: Password column empty (NULL or blank). Use 'Fill Passwords' or 'Create/Update User' tools.</em>";
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Test Login</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}form{max-width:420px}input[type=text],input[type=password]{width:100%;padding:8px;margin:6px 0}button{padding:8px 12px}</style>
</head>
<body>
    <h2>Test Login (web)</h2>
    <p>Masukkan email dan password untuk memeriksa apakah password di DB cocok (tanpa CLI).</p>
    <form method="post">
        <label>Email</label>
        <input type="text" name="email" required placeholder="budi@gmail.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <label>Password</label>
        <input type="password" name="password" required placeholder="password123">
        <button type="submit">Test</button>
    </form>

    <?php if ($msg): ?>
        <hr>
        <div><?= $msg ?></div>
    <?php endif; ?>

    <hr>
    <p>Other tools: <a href="web_create_user.php">Create / Update User</a> | <a href="web_fill_passwords.php">Fill Empty Passwords</a></p>
</body>
</html>