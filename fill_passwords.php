<?php
// File: fill_passwords.php
// Usage: php fill_passwords.php
// This script will set a password for users who currently have NULL or empty password.

require_once __DIR__ . '/app/config/database.php';
if (!isset($pdo)) {
    echo "Error: PDO connection not found. Check app/config/database.php\n";
    exit(1);
}

echo "\n== Fill empty passwords (interactive) ==\n";

// Count users with empty password
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users WHERE password IS NULL OR password = ''");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$missing = (int) ($row['cnt'] ?? 0);

if ($missing === 0) {
    echo "Tidak ditemukan user dengan password kosong. Tidak ada perubahan yang diperlukan.\n";
    exit(0);
}

echo "Ditemukan $missing user dengan password kosong.\n";

// Prompt password to set (default password123)
fwrite(STDOUT, "Masukkan password yang akan di-set untuk user tersebut [password123]: ");
$input = trim(fgets(STDIN));
$password = $input === '' ? 'password123' : $input;

fwrite(STDOUT, "Konfirmasi: Anda akan mengganti password $missing user menjadi '$password'. Lanjutkan? (y/n) [n]: ");
$confirm = trim(fgets(STDIN));
if (strtolower($confirm) !== 'y') {
    echo "Dibatalkan oleh user. Tidak ada perubahan dilakukan.\n";
    exit(0);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $update = $pdo->prepare("UPDATE users SET password = ? WHERE password IS NULL OR password = ''");
    $update->execute([$hash]);
    $count = $update->rowCount();
    echo "Selesai: $count user telah diperbarui dengan password baru.\n";
    echo "Contoh login: email salah satu user (cek tabel users) / password: $password\n";
    exit(0);
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
    exit(1);
}
