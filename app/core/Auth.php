<?php
// File: app/core/Auth.php

class Auth {
    private static $user_data = null;

    /**
     * Memulai Auth, dipanggil di index.php
     * Mengambil data user dari session jika ada
     */
    public static function handle() {
        if (isset($_SESSION['user_id']) && self::$user_data === null) {
            // Ambil data user dari DB dan simpan di static var
            global $pdo;
            if (!$pdo) {
                // Pastikan $pdo ada
                require_once __DIR__ . '/../config/database.php';
            }
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            self::$user_data = $stmt->fetch(PDO::FETCH_OBJ);
        }
    }

    /**
     * Mencoba login user
     */
    public static function attempt($email, $password) {
        global $pdo;
        // Jika $pdo belum terdefinisi, coba include config database
        if (!$pdo) {
            require_once __DIR__ . '/../config/database.php';
        }
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        // 1. Cek User ada
        if (!$user) {
            return false;
        }

        // Jika DB memiliki kolom is_active, pastikan akun aktif
        if (self::usersHasColumn('is_active')) {
            $isActive = $user->is_active ?? null;
            if ($isActive === '0' || $isActive === 0) {
                // Jangan login, beri pesan
                $_SESSION['flash_message'] = 'Akun Anda belum aktif. Tunggu verifikasi Admin.';
                return false;
            }
        }

        // 2. Verifikasi Password
        if (password_verify($password, $user->password)) {
            // Sukses! Simpan data ke session
            $_SESSION['user_id'] = $user->id;
            self::$user_data = $user;
            return true;
        }

        // Password salah
        return false;
    }

    /**
     * Proses Logout
     */
    public static function logout() {
        self::$user_data = null;
        session_unset();
        session_destroy();
    }

    /**
     * Cek apakah user sudah login
     */
    public static function check() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Mengambil data user yang sedang login (sebagai Object)
     * Cth: Auth::user()->name
     */
    public static function user() {
        return self::$user_data;
    }

    /**
     * Mengambil ID user yang sedang login
     */
    public static function id() {
        return self::$user_data->id ?? null;
    }

    /**
     * Mengambil role user yang sedang login
     * Cth: Auth::role() -> 'admin'
     */
    public static function role() {
        return self::$user_data->role ?? 'guest';
    }

    /**
     * "Middleware" untuk memproteksi halaman
     * Jika gagal, akan di-redirect ke halaman login
     */
    public static function middleware($require = null) {
        // Jika tidak ada requirement, cukup cek login
        if (!self::check()) {
            header('Location: index.php?c=auth&a=login');
            exit;
        }

        if ($require === null) return;

        // Jika requirement adalah role name (admin/manager/user), cek role
        $rolesMap = [];
        $rolesFile = __DIR__ . '/../config/roles.php';
        if (file_exists($rolesFile)) {
            $rolesMap = require $rolesFile;
        }

        // Jika requirement matches a role key, require that role
        if (is_string($require) && array_key_exists($require, $rolesMap)) {
            if (self::role() !== $require) {
                header('HTTP/1.1 403 Forbidden');
                die('403 Forbidden: Anda harus menjadi ' . $require . ' untuk mengakses halaman ini.');
            }
            return;
        }

        // Otherwise treat requirement as a permission name
        if (is_string($require)) {
            if (!self::can($require)) {
                header('HTTP/1.1 403 Forbidden');
                die('403 Forbidden: Anda tidak memiliki izin untuk mengakses halaman ini.');
            }
        }
    }

    /**
     * Cek apakah user memiliki role tertentu
     */
    public static function hasRole($roleName) {
        return self::role() === $roleName;
    }

    /**
     * Cek apakah user memiliki permission tertentu berdasarkan mapping di config/roles.php
     */
    public static function can($permission) {
        if (!self::check()) return false;
        $rolesFile = __DIR__ . '/../config/roles.php';
        if (!file_exists($rolesFile)) return false;
        $map = require $rolesFile;
        $role = self::role();
        if (!isset($map[$role]) || !is_array($map[$role])) return false;
        return in_array($permission, $map[$role]);
    }

    // Cache for users table columns
    private static $usersColumnsCache = null;

    // Cek apakah tabel users punya kolom tertentu
    private static function usersHasColumn($name) {
        global $pdo;
        if ($pdo === null) {
            require_once __DIR__ . '/../config/database.php';
        }
        if (self::$usersColumnsCache === null) {
            try {
                $stmt = $pdo->prepare("SHOW COLUMNS FROM users");
                $stmt->execute();
                $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $map = [];
                foreach ($cols as $c) { $map[$c] = true; }
                self::$usersColumnsCache = $map;
            } catch (Exception $e) {
                self::$usersColumnsCache = [];
            }
        }
        return isset(self::$usersColumnsCache[$name]);
    }
}