<?php
// File: index.php (di folder root)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Load CSRF Class
require_once __DIR__ . '/app/core/Csrf.php';
// 1.b Load Database config so $pdo is available globally
require_once __DIR__ . '/app/config/database.php';
// 2. BARU: Load dan Handle Auth
require_once __DIR__ . '/app/core/Auth.php';
Auth::handle(); // Ambil data user dari session


// --- BARU: Logic Routing & Proteksi ---
$controllerName = $_GET['c'] ?? 'destinations'; // Default 'destinations'
$actionName = $_GET['a'] ?? 'index';

// Pengecualian: Halaman Auth (login/authenticate) boleh diakses publik
$publicRoutes = [
    'auth' => ['login', 'authenticate']
];

if (!isset($publicRoutes[$controllerName]) || !in_array($actionName, $publicRoutes[$controllerName])) {
    // Jika rute BUKAN publik, cek apakah sudah login
    if (!Auth::check()) {
        // Jika belum login, PAKSA ke halaman login
        header('Location: index.php?c=auth&a=login');
        exit;
    }
}
// --- AKHIR PERUBAHAN ROUTING ---


$controllerFile = __DIR__ . '/app/controllers/' . ucfirst($controllerName) . 'Controller.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $className = ucfirst($controllerName) . 'Controller';

    if (class_exists($className)) {
        $controller = new $className();
        
        $id = $_GET['id'] ?? null;

        if (method_exists($controller, $actionName)) {
            if ($id !== null) {
                $controller->$actionName($id);
            } else {
                $controller->$actionName();
            }
        } else {
            echo "Error: Action '$actionName' not found in controller '$className'.";
        }
    } else {
        echo "Error: Class '$className' not found in file '$controllerFile'.";
    }
} else {
    echo "Error: Controller file '$controllerFile' not found.";
}