<?php
// File: seed.php
// Jalankan file ini dari terminal: php seed.php

echo "Mulai Seeding...\n";

// 1. Load Koneksi Database
require_once __DIR__ . '/app/config/database.php'; // $pdo
if (!isset($pdo)) {
    die("Koneksi PDO tidak ditemukan. Cek 'database.php'.\n");
}

// 2. Load semua file factory
require_once __DIR__ . '/app/factories/UserFactory.php';
require_once __DIR__ . '/app/factories/DestinationFactory.php';
require_once __DIR__ . '/app/factories/ReviewFactory.php';

// 3. Inisialisasi Factory
$userFactory = new UserFactory($pdo);
$destFactory = new DestinationFactory($pdo);
$reviewFactory = new ReviewFactory($pdo);

// 4. Jalankan Seeding (Sesuai Soal)
// 50 patients -> 50 users
echo "Membuat 50 Users (Patients)...\n";
$userIds = $userFactory->createMany(50);
echo "Berhasil membuat " . count($userIds) . " users.\n";

// 20 doctors -> 20 destinations
echo "Membuat 20 Destinations (Doctors)...\n";
$destIds = $destFactory->createMany(20);
echo "Berhasil membuat " . count($destIds) . " destinations.\n";

// 100 appointments -> 100 reviews
echo "Membuat 100 Reviews (Appointments)...\n";
$reviewIds = $reviewFactory->createMany(100);
echo "Berhasil membuat " . count($reviewIds) . " reviews.\n";

// Contoh penggunaan method lain:
echo "Membuat 5 review di tanggal spesifik...\n";
$reviewFactory->createInRange('2024-01-01', '2024-01-31', 5);

echo "\nSeeding Selesai!\n";
?>
