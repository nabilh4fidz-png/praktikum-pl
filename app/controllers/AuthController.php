<?php
// File: app/controllers/AuthController.php

require_once __DIR__ . '/../core/Controller.php';
// Auth.php sudah di-load di index.php

class AuthController extends Controller {

    /**
     * Menampilkan halaman/form login
     */
    public function login() {
        // Jangan tampilkan header/footer layout
        // (Ini adalah view khusus)
        $viewFile = __DIR__ . '/../views/auth/login.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            echo "Error: View login tidak ditemukan.";
        }
    }

    /**
     * Memproses data login dari form
     */
    public function authenticate() {
        // Pastikan CSRF valid
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

        $email = $_POST['email'];
        $password = $_POST['password'];

        if (Auth::attempt($email, $password)) {
            // Login sukses, arahkan ke halaman utama
            header('Location: index.php?c=destinations&a=index');
            exit;
        } else {
            // Login gagal, kembali ke form login dengan pesan error
            $_SESSION['flash_message'] = 'Login Gagal! Email atau Password salah.';
            header('Location: index.php?c=auth&a=login');
            exit;
        }
    }

    /**
     * Proses Logout
     */
    public function logout() {
        Auth::logout();
        header('Location: index.php?c=auth&a=login');
        exit;
    }
}