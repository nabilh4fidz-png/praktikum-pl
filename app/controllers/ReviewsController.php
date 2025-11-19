<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Validator.php';

class ReviewsController extends Controller {

    private $reviewModel;

    public function __construct() {
        $this->reviewModel = $this->model('Review');
    }

    /**
     * Menyimpan review baru (Semua role boleh)
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
            
            $destination_id = $_POST['destination_id'];

            $validator = Validator::make($_POST);
            $validator->field('rating', 'Rating')->required()->numeric()->between(1, 5); 
            $validator->field('comment', 'Komentar')->required();

            if ($validator->fails()) {
                $_SESSION['review_errors'] = $validator->getErrors();
                header('Location: index.php?c=destinations&a=show&id=' . $destination_id);
                exit;
            }

            // BARU: Siapkan data untuk model
            $data_to_save = [
                'destination_id' => $destination_id,
                'user_id' => Auth::id(), // Ambil ID dari sesi
                'rating' => $_POST['rating'],
                'comment' => $_POST['comment']
            ];

            $reviewId = null;
            $reviewId = $this->reviewModel->create($data_to_save);
            if ($reviewId) {
                $_SESSION['flash_message'] = 'Review berhasil ditambahkan!';
            } else {
                $_SESSION['flash_message'] = 'Gagal menambahkan review.';
            }
            // Notify manager if destination has a manager_user_id
            try {
                $destinationModel = $this->model('Destination');
                $dest = $destinationModel->getById($destination_id);

                // simple logger to help debug notification issues
                $log = function($msg) {
                    $t = date('Y-m-d H:i:s');
                    file_put_contents(__DIR__ . '/../../notifications_debug.log', "[$t] " . $msg . PHP_EOL, FILE_APPEND);
                };

                if (!$dest) {
                    $log("No destination found for id={$destination_id}");
                } else {
                    $log("Destination found id={$destination_id}, manager_user_id=" . ($dest['manager_user_id'] ?? 'NULL'));
                }

                if ($dest && !empty($dest['manager_user_id'])) {
                    $notifModel = $this->model('Notification');
                    $managerId = $dest['manager_user_id'];
                    $actorId = Auth::id();
                    $reviewerName = 'Seorang pengguna';
                    if (Auth::user() && isset(Auth::user()->name)) {
                        $reviewerName = Auth::user()->name;
                    }
                    $type = 'new_review';
                    $message = sprintf('%s memberi review baru pada destinasi "%s" (rating: %s).', $reviewerName, $dest['name'] ?? 'destinasi', $_POST['rating']);
                    $data = ['destination_id' => $destination_id, 'review_id' => $reviewId, 'rating' => $_POST['rating']];
                    $created = false;
                    try {
                        $created = $notifModel->create($managerId, $actorId, $type, $message, $data);
                        $log("Notification create returned: " . var_export($created, true));
                    } catch (Exception $e) {
                        $log("Notification create failed: " . $e->getMessage());
                    }
                } else {
                    $log("Destination has no manager or manager_user_id empty; notification skipped for dest={$destination_id}");
                }
            } catch (Exception $e) {
                // log notification errors for debugging
                file_put_contents(__DIR__ . '/../../notifications_debug.log', "[" . date('Y-m-d H:i:s') . "] Exception in notification block: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
            }

            header('Location: index.php?c=destinations&a=show&id=' . $destination_id);
            exit;
        }
    }

    /**
     * BARU: Fungsi untuk menghapus review
     * (Hanya Admin atau Pemilik Review)
     */
    public function delete($id) {
        $review = $this->reviewModel->getById($id);
        if (!$review) {
            echo "404 Not Found"; return;
        }

        // Cek Hak Akses: Admin ATAU Pemilik Review
        $isOwner = ($review['user_id'] == Auth::id());
    $isAdmin = (Auth::hasRole('admin'));

        if (!$isAdmin && !$isOwner) {
            header('HTTP/1.1 403 Forbidden');
            die('403 Forbidden: Anda tidak punya hak akses untuk menghapus review ini.');
        }

        $this->reviewModel->delete($id);
        $_SESSION['flash_message'] = 'Review berhasil dihapus.';
        
        header('Location: index.php?c=destinations&a=show&id=' . $review['destination_id']);
        exit;
    }
}