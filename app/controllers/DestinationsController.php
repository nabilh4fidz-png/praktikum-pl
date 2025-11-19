<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Validator.php'; // Panggil Validator
// Csrf.php dipanggil di index.php, jadi tidak perlu di sini

class DestinationsController extends Controller {

    private $destinationModel;
    private $categoryModel;
    private $districtModel;
    private $facilityModel;

    public function __construct() {
        $this->destinationModel = $this->model('Destination');
        $this->categoryModel = $this->model('Category');
        $this->districtModel = $this->model('District');
        $this->facilityModel = $this->model('Facility');
    }

    /**
     * Menampilkan daftar destinasi
     * --- DIUBAH UNTUK SORTING (Pengurutan) ---
     */
    public function index() {
        // 1. Ambil parameter Search & Filter (TETAP SAMA)
        $search = $_GET['search'] ?? null;
        $filter_category = $_GET['filter_category'] ?? null;

        // --- BARU: Ambil parameter Sorting ---
        $sort_by_input = $_GET['sort_by'] ?? ''; // cth: 'name', 'category_name'
        $order_input = strtolower($_GET['order'] ?? ''); // cth: 'asc', 'desc'

        // 2. Tentukan limit data per halaman
        $limit = 5;
        
        // 3. Dapatkan halaman saat ini dari URL
        $page = (isset($_GET['page']) && is_numeric($_GET['page'])) ? (int)$_GET['page'] : 1;
        
        // --- BARU: Validasi parameter Sorting untuk keamanan SQL ---
        // Ini adalah kolom *alias* di SQL yang boleh di-sort
        $allowed_sort_aliases = ['name', 'category_name', 'district_name', 'address'];
        $sort_column = 'd.created_at'; // Default sort (terbaru)
        
        if (in_array($sort_by_input, $allowed_sort_aliases)) {
            // Jika input 'sort_by' valid, gunakan itu
            // (PENTING: 'name' di sini adalah alias 'd.name' atau 'c.name' di model)
            // Kita akan tangani pemetaan ini di Model
            $sort_column = $sort_by_input;
        }

        $sort_order = 'DESC'; // Default sort (terbaru)
        if ($order_input === 'asc') {
            $sort_order = 'ASC';
        }
        // --- AKHIR VALIDASI SORTING ---

    // 4. Hitung total data (SESUAI HASIL FILTER, sorting tidak mempengaruhi total)
    // Hanya tampilkan destinasi yang terverifikasi untuk publik; admin/manager boleh melihat semua
    $only_verified = !(Auth::hasRole('admin') || Auth::hasRole('manager'));
    $total_items = $this->destinationModel->getTotalCount($search, $filter_category, $only_verified);
        
        // 5. Hitung total halaman
        $total_pages = ceil($total_items / $limit);
        
        // 6. Ambil data destinasi (DENGAN PARAMETER SORTING BARU)
        $destinations_on_page = $this->destinationModel->getAll(
            $page, 
            $limit, 
            $search, 
            $filter_category, 
            $sort_column,  // Kirim kolom yang sudah divalidasi
            $sort_order,    // Kirim order yang sudah divalidasi
            $only_verified
        );
        
        // 7. Ambil data kategori (untuk dropdown filter)
        $categories = $this->categoryModel->getAll();

        // 8. Buat query string untuk pagination (HARUS BAWA SEMUA PARAMETER)
        $query_params = [];
        if ($search) $query_params['search'] = $search;
        if ($filter_category) $query_params['filter_category'] = $filter_category;
        if ($sort_by_input) $query_params['sort_by'] = $sort_by_input; // Bawa parameter sort
        if ($order_input) $query_params['order'] = $order_input;       // Bawa parameter sort
        
        // String untuk link pagination (di bawah tabel)
        $pagination_query_string = http_build_query($query_params);

        // 9. Buat query string untuk header link (HANYA BAWA SEARCH/FILTER)
        $header_query_params = [];
        if ($search) $header_query_params['search'] = $search;
        if ($filter_category) $header_query_params['filter_category'] = $filter_category;
        
        // String untuk link header (di atas tabel)
        $header_query_string = http_build_query($header_query_params);


        // 10. Siapkan data untuk dikirim ke view
        $data = [
            'destinations'    => $destinations_on_page,
            'categories'      => $categories,
            'current_page'    => $page,
            'total_pages'     => $total_pages,
            'limit'           => $limit,
            'search'          => $search,
            'filter_category' => $filter_category,
            // Kirim parameter sort (mentah) ke view untuk logic panah
            'sort_by'         => $sort_by_input, 
            'order'           => $order_input,
            // Kirim query string
            'pagination_query_string' => $pagination_query_string ? '&' . $pagination_query_string : '',
            'header_query_string'     => $header_query_string ? '&' . $header_query_string : ''
        ];
        
        $this->view('destinations/index', $data);
    }

    // ... (Fungsi show(), create(), store(), edit(), update() ... TIDAK BERUBAH) ...
    
    // ... (Fungsi delete(), recycleBin(), restore(), forceDelete() ... TIDAK BERUBAH) ...
    
    // ... (Fungsi autoDelete(), bulkAction() ... TIDAK BERUBAH) ...



    /**
     * Menampilkan detail satu destinasi
     */
    public function show($id) {
        $reviewModel = $this->model('Review');
        $data = [
            'destination' => $this->destinationModel->getById($id),
            'reviews' => $reviewModel->getByDestinationId($id)
        ];

        if (!$data['destination']) {
            echo "404 Not Found";
            return;
        }

        $this->view('destinations/show', $data);
    }

    /**
     * Menampilkan form untuk menambah data baru
     */
    public function create() {
        // Proteksi: hanya Admin atau Manager yang boleh mengakses form tambah
        Auth::middleware();
        if (!Auth::hasRole('admin') && !Auth::hasRole('manager')) {
            header('HTTP/1.1 403 Forbidden');
            die('403 Forbidden: Anda tidak punya hak untuk menambah destinasi.');
        }

        // Jika admin mengakses, kirim daftar manager agar admin bisa assign manager ke destinasi
        $managers = [];
        if (Auth::hasRole('admin')) {
            $userModel = $this->model('User');
            if ($userModel) $managers = $userModel->getManagers();
        }

        $data = [
            'categories' => $this->categoryModel->getAll(),
            'districts' => $this->districtModel->getAll(),
            'facilities' => $this->facilityModel->getAll(),
            'destination' => null, 
            'form_action' => 'index.php?c=destinations&a=store',
            'page_title' => 'Tambah Destinasi Baru',
            'managers' => $managers
        ];
        $this->view('destinations/form', $data);
    }

    /**
     * Menyimpan data baru ke database
     * (Fitur: CSRF, Validator)
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // 1. Verifikasi Token CSRF
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

            // Proteksi: hanya Admin atau Manager
            Auth::middleware();
            if (!Auth::hasRole('admin') && !Auth::hasRole('manager')) {
                header('HTTP/1.1 403 Forbidden');
                die('403 Forbidden: Anda tidak punya hak untuk menambah destinasi.');
            }

            // 2. Validasi data
            $validator = Validator::make($_POST);
            $validator->field('name', 'Nama')->required()->unique('destinations', 'name');
            $validator->field('address', 'Alamat')->required();
            $validator->field('category_id', 'Kategori')->required()->numeric();
            $validator->field('district_id', 'Distrik')->required()->numeric()->in([1,2,3,4,5,6]); // Sesuaikan jika ID distrik beda

            // 3. Cek jika validasi gagal
            if ($validator->fails()) {
                $_SESSION['validation_errors'] = $validator->getErrors();
                $_SESSION['old_input'] = $_POST;
                header('Location: index.php?c=destinations&a=create');
                exit;
            }

            // 4. Jika lolos validasi, simpan data
            // Jika yang menambahkan adalah Manager, tandai sebagai pending / butuh verifikasi
            if (Auth::hasRole('manager')) {
                $_POST['manager_user_id'] = Auth::id();
                // gunakan kolom is_verified jika ada di DB
                $_POST['is_verified'] = 0; // 0 = pending
                $_SESSION['flash_message'] = 'Destinasi dikirimkan untuk diverifikasi oleh Admin.';
            } else {
                $_SESSION['flash_message'] = 'Destinasi berhasil ditambahkan!';
            }
            $this->destinationModel->create($_POST);
            header('Location: index.php?c=destinations&a=index');
            exit;
        }
    }

    /**
     * Menampilkan form untuk mengedit data
     */
    public function edit($id) {
        Auth::middleware();
        $destinationData = $this->destinationModel->getById($id);

        if (!$destinationData) {
            echo "404 Not Found";
            return;
        }

        // Jika user adalah manager, pastikan hanya bisa edit destinasi miliknya
        if (Auth::hasRole('manager')) {
            if (!isset($destinationData['manager_user_id']) || $destinationData['manager_user_id'] != Auth::id()) {
                header('HTTP/1.1 403 Forbidden');
                die('403 Forbidden: Anda hanya bisa mengedit destinasi milik Anda sendiri.');
            }
        }

        $managers = [];
        if (Auth::hasRole('admin')) {
            $userModel = $this->model('User');
            if ($userModel) $managers = $userModel->getManagers();
        }

        $data = [
            'categories' => $this->categoryModel->getAll(),
            'districts' => $this->districtModel->getAll(),
            'facilities' => $this->facilityModel->getAll(),
            'destination' => $destinationData, 
            'form_action' => 'index.php?c=destinations&a=update&id=' . $id,
            'page_title' => 'Edit Destinasi',
            'managers' => $managers
        ];
        $this->view('destinations/form', $data);
    }

    /**
     * Memperbarui data di database
     * (Fitur: CSRF, Validator)
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // 1. Verifikasi Token CSRF
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
            
            // 2. Validasi data
            $validator = Validator::make($_POST);
            $validator->field('name', 'Nama')->required()->unique('destinations', 'name', $id); // Pakai exceptId
            $validator->field('address', 'Alamat')->required();
            $validator->field('category_id', 'Kategori')->required()->numeric();
            $validator->field('district_id', 'Distrik')->required()->numeric()->in([1,2,3,4,5,6]);

            // 3. Cek jika validasi gagal
            if ($validator->fails()) {
                $_SESSION['validation_errors'] = $validator->getErrors();
                $_SESSION['old_input'] = $_POST;
                header('Location: index.php?c=destinations&a=edit&id=' . $id);
                exit;
            }
            
            // Proteksi: hanya admin atau owner manager yang boleh update
            Auth::middleware();
            $existing = $this->destinationModel->getById($id);
            if (!$existing) {
                echo "404 Not Found"; return;
            }
            if (Auth::hasRole('manager')) {
                if (!isset($existing['manager_user_id']) || $existing['manager_user_id'] != Auth::id()) {
                    header('HTTP/1.1 403 Forbidden');
                    die('403 Forbidden: Anda hanya bisa mengubah destinasi milik Anda sendiri.');
                }
                // Jika manager mengupdate, tandai kembali sebagai pending verifikasi
                $_POST['is_verified'] = 0;
            }

            $this->destinationModel->update($id, $_POST);
            $_SESSION['flash_message'] = 'Destinasi berhasil diperbarui!';
            header('Location: index.php?c=destinations&a=index');
            exit;
        }
    }

    // --- FUNGSI RECYCLE BIN (Tugas 7 Asli) ---

    /**
     * Soft Delete (Pindah ke Recycle Bin)
     */
    public function delete($id) {
        Auth::middleware();
        $existing = $this->destinationModel->getById($id);
        if (!$existing) { header('Location: index.php?c=destinations&a=index'); exit; }

        // Admin boleh menghapus apa saja; manager hanya yang miliknya
        if (Auth::hasRole('manager')) {
            if (!isset($existing['manager_user_id']) || $existing['manager_user_id'] != Auth::id()) {
                header('HTTP/1.1 403 Forbidden');
                die('403 Forbidden: Anda hanya bisa menghapus destinasi milik Anda sendiri.');
            }
        }

        if ($id) {
            $this->destinationModel->softDelete($id);
            $_SESSION['flash_message'] = 'Destinasi berhasil dipindahkan ke Recycle Bin!';
        }
        header('Location: index.php?c=destinations&a=index');
        exit;
    }

    /**
     * Menampilkan halaman Recycle Bin
     */
    public function recycleBin() {
        $data = [
            'deletedDestinations' => $this->destinationModel->getAllDeleted()
        ];
        $this->view('destinations/recycle_bin', $data);
    }

    /**
     * Restore (Kembalikan dari Recycle Bin)
     */
    public function restore($id) {
        if ($id) {
            $this->destinationModel->restore($id);
            $_SESSION['flash_message'] = 'Destinasi berhasil dipulihkan!';
        }
        header('Location: index.php?c=destinations&a=recycleBin');
        exit;
    }

    /**
     * Hapus Permanen (dari Recycle Bin)
     */
    public function forceDelete($id) {
        if ($id) {
            $this->destinationModel->forceDelete($id);
            $_SESSION['flash_message'] = 'Destinasi berhasil dihapus secara permanen!';
        }
        header('Location: index.php?c=destinations&a=recycleBin');
        exit;
    }

    /**
     * Approve a destination (set is_verified = 1). Admin only.
     */
    public function approve($id) {
        Auth::middleware();
        if (!Auth::hasRole('admin')) {
            header('HTTP/1.1 403 Forbidden');
            die('403 Forbidden: Hanya Admin yang bisa meng-approve destinasi.');
        }

        if ($id) {
            $this->destinationModel->setVerified($id, 1);
            $_SESSION['flash_message'] = 'Destinasi telah disetujui dan aktif untuk publik.';
        }
        header('Location: index.php?c=destinations&a=index');
        exit;
    }
    
    // --- FUNGSI RECYCLE BIN ENHANCEMENT (Soal Tambahan) ---

    /**
     * A. Controller Action untuk Auto-Delete
     */
    public function autoDelete() {
        $days = 30; // Sesuai soal, default 30 hari
        $deletedCount = $this->destinationModel->autoDeleteOld($days);
        
        if ($deletedCount > 0) {
            $_SESSION['flash_message'] = "Berhasil! $deletedCount destinasi yang lebih lama dari $days hari telah dihapus permanen.";
        } else {
            $_SESSION['flash_message'] = "Tidak ada destinasi di recycle bin yang lebih lama dari $days hari untuk dihapus.";
        }
        
        header('Location: index.php?c=destinations&a=recycleBin');
        exit;
    }

    /**
     * B. Controller Action untuk Bulk Restore / Bulk Delete
     */
    public function bulkAction() {
        // Validasi input
        if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_POST['ids']) || !is_array($_POST['ids']) || empty($_POST['ids'])) {
            $_SESSION['flash_message'] = "Error: Tidak ada destinasi yang dipilih.";
            header('Location: index.php?c=destinations&a=recycleBin');
            exit;
        }

        // Verifikasi CSRF (Wajib untuk semua aksi POST)
        // Kita asumsikan CSRF token dikirim di dalam form bulk action
        // Jika belum, kita harus tambahkan di view recycle_bin.php
        // (Kita akan tambahkan sekarang)
        
        // Catatan: Kode dari jawaban sebelumnya belum ada CSRF di bulkAction
        // Mari kita tambahkan sekarang
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');


        $ids = $_POST['ids'];
        $action = $_POST['action'] ?? 'none'; // 'restore' atau 'delete'
        $count = 0;

        if ($action == 'restore') {
            $count = $this->destinationModel->restoreBulk($ids);
            $_SESSION['flash_message'] = "Berhasil! $count destinasi telah dipulihkan.";
        } elseif ($action == 'delete') {
            $count = $this->destinationModel->forceDeleteBulk($ids);
            $_SESSION['flash_message'] = "Berhasil! $count destinasi telah dihapus permanen.";
        } else {
            $_SESSION['flash_message'] = "Error: Aksi tidak valid.";
        }

        header('Location: index.php?c=destinations&a=recycleBin');
        exit;
    }

}