<?php
// File: test_login.php
// Usage: php test_login.php email password
// Example: php test_login.php budi@gmail.com password123

require_once __DIR__ . '/app/config/database.php';
if (!isset($pdo)) {
    echo "Error: PDO connection not found. Check app/config/database.php\n";
    exit(1);
}

if ($argc < 3) {
    echo "Usage: php test_login.php email password\n";
    exit(1);
}

$email = $argv[1];
$password = $argv[2];

$stmt = $pdo->prepare('SELECT id, email, password FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User with email '$email' not found.\n";
    exit(2);
}

echo "Found user: id={$user['id']} email={$user['email']}\n";
$pw = $user['password'];
if ($pw === null || $pw === '') {
    echo "Password column is empty (NULL or empty string).\n";
    exit(3);
}

echo "Password length: " . strlen($pw) . "\n";
// Show prefix to detect hash type safely
echo "Password sample prefix: " . substr($pw,0,6) . "\n";

if (password_verify($password, $pw)) {
    echo "password_verify -> MATCH: The supplied password is correct.\n";
    exit(0);
} else {
    echo "password_verify -> NO MATCH: The supplied password did not verify.\n";
    exit(4);
}
