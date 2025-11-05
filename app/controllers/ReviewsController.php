<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Validator.php'; // Panggil Validator
// Csrf.php dipanggil di index.php, jadi tidak perlu di sini

class ReviewsController extends Controller {

    public function __construct() {
        // parent::__construct();
    }

    /**
     * Menyimpan review baru
     * (Fitur: CSRF (Soal 5), Validator (Soal 1))
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

            $reviewModel = $this->model('Review');
            $destination_id = $_POST['destination_id'];

            // Adaptasi Soal 1
            $validator = Validator::make($_POST);
            $validator->field('user_name', 'Nama Anda')->required();
            // Adaptasi Soal 1: rule 'numeric' dan 'between'
            $validator->field('rating', 'Rating')->required()->numeric()->between(1, 5); 
            $validator->field('comment', 'Komentar')->required();

            if ($validator->fails()) {
                $_SESSION['review_errors'] = $validator->getErrors();
                header('Location: index.php?c=destinations&a=show&id=' . $destination_id);
                exit;
            }

            if ($reviewModel->create($_POST)) {
                $_SESSION['flash_message'] = 'Review berhasil ditambahkan!';
            } else {
                $_SESSION['flash_message'] = 'Gagal menambahkan review.';
            }
            
            header('Location: index.php?c=destinations&a=show&id=' . $destination_id);
            exit;
        }
    }
}
