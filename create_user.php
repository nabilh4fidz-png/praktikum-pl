<?php
// File: create_user.php
// Usage: php create_user.php
// Interaktif: masukkan name, email, password, phone, role (default disediakan)

// Load DB config (membuat $pdo)
require_once __DIR__ . '/app/config/database.php';
if (!isset($pdo)) {
    echo "Error: PDO connection not found. Cek app/config/database.php\n";
    exit(1);
}

function prompt($label, $default = '') {
    if ($default !== '') {
        echo "$label [$default]: ";
    } else {
        echo "$label: ";
    }
    $line = trim(fgets(STDIN));
    return $line === '' ? $default : $line;
}

echo "\n== Buat / Update User (interactive) ==\n";

$name = prompt('Name', 'Budi');
$email = prompt('Email', 'budi@gmail.com');
$phone = prompt('Phone', '08123456789');
$password = prompt('Password', 'password123');
$role = prompt('Role', 'user');

if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    echo "Email tidak valid.\n";
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // Cek apakah user sudah ada
    $stmt = $pdo->prepare("SELECT id, email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        echo "User dengan email $email sudah ada (id={$existing['id']}).\n";
        $choice = prompt('Ganti password user ini? (y/n)', 'y');
        if (strtolower($choice) === 'y') {
            $up = $pdo->prepare("UPDATE users SET name = ?, phone = ?, password = ?, role = ? WHERE email = ?");
            $up->execute([$name, $phone, $hash, $role, $email]);
            echo "Password user diupdate. Email: $email | Password: $password\n";
            exit(0);
        } else {
            echo "Tidak ada perubahan.\n";
            exit(0);
        }
    } else {
        $ins = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        $ins->execute([$name, $email, $phone, $hash, $role]);
        echo "User dibuat. Email: $email | Password: $password\n";
        exit(0);
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
    exit(1);
}
