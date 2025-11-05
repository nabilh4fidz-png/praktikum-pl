<?php
// File: app/helpers/DateHelper.php

/**
 * B. DateHelper Class
 * Class helper untuk memformat tanggal.
 */
class DateHelper {

    /**
     * 1. format($date, $format)
     * Memformat tanggal ke format custom.
     */
    public static function format($date, $format = 'd M Y, H:i') {
        try {
            return (new DateTime($date))->format($format);
        } catch (Exception $e) {
            return 'Tanggal tidak valid';
        }
    }

    /**
     * 2. age($birthdate)
     * Menghitung umur berdasarkan tanggal lahir.
     */
    public static function age($birthdate) {
        try {
            return (new DateTime($birthdate))->diff(new DateTime())->y;
        } catch (Exception $e) {
            return 'Tanggal tidak valid';
        }
    }

    /**
     * 3. diffHuman($date)
     * Menampilkan perbedaan waktu (misal: "2 jam lalu").
     */
    public static function diffHuman($date) {
        try {
            $timestamp = strtotime($date);
            $now = time();
            $diff = $now - $timestamp;

            if ($diff < 60) {
                return $diff . ' detik lalu';
            } elseif ($diff < 3600) {
                return floor($diff / 60) . ' menit lalu';
            } elseif ($diff < 86400) {
                return floor($diff / 3600) . ' jam lalu';
            } elseif ($diff < 2592000) { // 30 hari
                return floor($diff / 86400) . ' hari lalu';
            } elseif ($diff < 31536000) { // 12 bulan
                return floor($diff / 2592000) . ' bulan lalu';
            } else {
                return floor($diff / 31536000) . ' tahun lalu';
            }
        } catch (Exception $e) {
            return 'Tanggal tidak valid';
        }
    }

    /**
     * 4. toMysql($date)
     * Mengkonversi tanggal (dari format apapun) ke format MySQL (Y-m-d H:i:s).
     */
    public static function toMysql($date) {
        try {
            return (new DateTime($date))->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * 5. isWeekend($date)
     * Mengecek apakah sebuah tanggal adalah Sabtu atau Minggu.
     */
    public static function isWeekend($date) {
        try {
            // 'N' mengembalikan 1 (Senin) s/d 7 (Minggu)
            $dayOfWeek = (new DateTime($date))->format('N');
            return ($dayOfWeek >= 6); // 6 = Sabtu, 7 = Minggu
        } catch (Exception $e) {
            return false;
        }
    }
}