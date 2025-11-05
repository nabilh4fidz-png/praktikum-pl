<?php

require_once __DIR__ . '/../core/Model.php';

class Review extends Model {
    protected $table = 'reviews';

    /**
     * Modifikasi Soal 2 (Factory)
     * Ambil nama dari tabel 'users' jika user_id ada,
     * jika tidak, pakai 'user_name' (dari form web)
     */
    public function getByDestinationId($destination_id) {
        $sql = "SELECT 
                    r.*, 
                    COALESCE(u.name, r.user_name) as display_user_name 
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.destination_id = ? 
                ORDER BY r.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$destination_id]);
        return $stmt->fetchAll();
    }

    /**
     * Fungsi ini TIDAK DIUBAH, agar form web (Tugas 6) tetap berfungsi
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (destination_id, user_name, rating, comment) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['destination_id'],
            $data['user_name'],
            $data['rating'],
            $data['comment']
        ]);
    }
}
