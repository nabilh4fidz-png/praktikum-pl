<?php

class Controller {
    
    /**
     * Memuat file model
     */
    public function model($model) {
        $modelFile = __DIR__ . '/../models/' . $model . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            if (class_exists($model)) {
                return new $model();
            }
        }
        return null;
    }

    /**
     * Memuat file view
     */
    public function view($view, $data = []) {
        // Ekstrak data agar bisa diakses sebagai variabel di view
        extract($data);
        
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            // Muat header
            require_once __DIR__ . '/../views/layout/header.php';
            
            // Muat konten view
            require_once $viewFile;
            
            // Muat footer
            require_once __DIR__ . '/../views/layout/footer.php';
        } else {
            echo "Error: View file '$viewFile' not found.";
        }
    }
}