<?php
// File: app/factories/BaseFactory.php

class BaseFactory {
    protected $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // --- FAKER HELPERS (Data Palsu Sederhana) ---
    
    protected function fakerName() {
        $first = ['Andi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi', 'Joko', 'Lina', 'Mega', 'Nina'];
        $last = ['Santoso', 'Wijaya', 'Susanto', 'Lee', 'Putra', 'Pratama', 'Wati', 'Lestari', 'Kusuma', 'Tan'];
        return $first[array_rand($first)] . ' ' . $last[array_rand($last)];
    }

    protected function fakerEmail($name) {
        return str_replace(' ', '.', strtolower($name)) . rand(1, 99) . '@' . ['gmail.com', 'yahoo.com', 'mhs.example.com'][array_rand(['gmail.com', 'yahoo.com', 'mhs.example.com'])];
    }

    protected function fakerPhone() {
        return '+628' . rand(10, 99) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999);
    }

    protected function fakerComment() {
        $comments = [
            'Tempatnya bagus banget, rekomendasi!', 'Luar biasa, akan kembali lagi.', 'Cukup baik, tapi parkirnya susah.',
            'Sangat menyenangkan, anak-anak suka.', 'Agak kotor, perlu perbaikan.', 'Pemandangannya indah, udaranya sejuk.',
            'Harga tiket masuknya sepadan.', 'Biasa saja, tidak ada yang spesial.', 'Pelayanannya ramah, mantap!', 'Keren!'
        ];
        return $comments[array_rand($comments)];
    }

    protected function fakerDateTime($startDate = '2023-01-01 08:00:00', $endDate = '2025-10-30 17:00:00') {
        $startTimestamp = strtotime($startDate);
        $endTimestamp = strtotime($endDate);
        // Adaptasi soal: Weekday (Senin-Jumat) 08:00-17:00
        do {
            $randomTimestamp = mt_rand($startTimestamp, $endTimestamp);
            $dayOfWeek = date('N', $randomTimestamp); // 1 (Senin) - 7 (Minggu)
            $hour = date('H', $randomTimestamp);
        } while ($dayOfWeek > 5 || $hour < 8 || $hour >= 17); // Ulangi jika Sabtu/Minggu atau di luar jam kerja

        return date('Y-m-d H:i:s', $randomTimestamp);
    }

    protected function fakerAddress() {
        $streets = ['Jl. Sudirman', 'Jl. Ahmad Yani', 'Jl. Diponegoro', 'Jl. Gajah Mada', 'Jl. Kartini', 'Jl. Pahlawan'];
        return $streets[array_rand($streets)] . ' No. ' . rand(1, 100) . ', Balikpapan';
    }

    protected function fakerText($length = 50) {
        $text = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.";
        return substr($text, 0, $length);
    }
}
