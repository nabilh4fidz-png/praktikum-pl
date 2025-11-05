<?php
// File: app/core/Csrf.php

/**
 * 5. CSRF Protection
 * Class helper untuk membuat dan memvalidasi token CSRF.
 */
class Csrf {
    
    private static $tokenName = 'csrf_token';

    /**
     * Mengambil (atau membuat) token CSRF dari session.
     */
    public static function getToken() {
        // Jika token belum ada di session, buat yang baru
        if (empty($_SESSION[self::$tokenName])) {
            // Buat token acak yang aman secara kriptografis
            $_SESSION[self::$tokenName] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION[self::$tokenName];
    }

    /**
     * Memvalidasi token yang dikirim dengan yang ada di session.
     * Jika gagal, hentikan eksekusi dengan error 403.
     */
    public static function verifyOrFail($token) {
        $sessionToken = self::getToken(); // Ambil token yang tersimpan

        // Bandingkan token dengan aman (mencegah timing attacks)
        if (!hash_equals($sessionToken, $token)) {
            // Token tidak valid! Hentikan eksekusi.
            header('HTTP/1.1 403 Forbidden');
            die('403 Forbidden: Invalid CSRF Token.');
        }
    }
    
    /**
     * Membuat input hidden HTML yang berisi token.
     */
    public static function input() {
        $token = self::getToken();
        return '<input type="hidden" name="' . self::$tokenName . '" value="' . $token . '">';
    }

    /**
     * (Opsional) Membuat token baru
     */
    public static function regenerate() {
        $_SESSION[self::$tokenName] = bin2hex(random_bytes(32));
    }
}

