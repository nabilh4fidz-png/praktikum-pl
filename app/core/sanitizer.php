<?php
// File: app/core/Sanitizer.php

/**
 * A. Sanitizer Enhancement
 * Class helper untuk membersihkan input.
 */
class Sanitizer {

    /**
     * 1. phone($value)
     */
    public static function phone($value) {
        $digits = preg_replace('/\D/', '', $value);
        if (substr($digits, 0, 2) === '08') {
            $digits = '62' . substr($digits, 1);
        }
        if (substr($digits, 0, 2) !== '62') {
            return $value; // Kembalikan nilai asli
        }
        if (strlen($digits) < 11 || strlen($digits) > 14) {
             return $value; // Kembalikan nilai asli jika tidak wajar
        }
        $part1 = substr($digits, 0, 2); // 62
        $part2 = substr($digits, 2, 3); // 812
        $part3 = substr($digits, 5, 4); // 3456
        $part4 = substr($digits, 9);    // 7890 (sisa)
        return "+{$part1}-{$part2}-{$part3}-{$part4}";
    }

    /**
     * 2. name($value)
     */
    public static function name($value) {
        $cleaned = preg_replace('/[^a-zA-Z\s-]/', '', $value);
        $capitalized = ucwords(strtolower($cleaned));
        return $capitalized;
    }

    /**
     * 3. alphanumeric($value)
     */
    public static function alphanumeric($value) {
        $cleaned = preg_replace('/[^a-zA-Z0-9\s]/', '', $value);
        return $cleaned;
    }
}
