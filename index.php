<?php
// File: index.php (di folder root)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- INI PERBAIKANNYA ---
// Kita WAJIB memuat file class Csrf.php di sini
// agar dikenal oleh semua controller dan view.
require_once __DIR__ . '/app/core/Csrf.php';
// --- AKHIR PERBAIKAN ---


$controllerName = 'destinations';
$actionName = 'index';

if (isset($_GET['c'])) {
    $controllerName = strtolower($_GET['c']);
}

if (isset($_GET['a'])) {
    $actionName = strtolower($_GET['a']);
}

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

