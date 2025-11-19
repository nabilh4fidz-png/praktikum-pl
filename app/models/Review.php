<?php

require_once __DIR__ . '/../core/Model.php';

class Review extends Model {
    protected $table = 'reviews';

    /**
     * Mengambil review DAN nama user
     */
    public function getByDestinationId($destination_id) {
        $sql = "SELECT 
                    r.*, 
                    u.name as display_user_name 
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.destination_id = ? 
                ORDER BY r.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$destination_id]);
        return $stmt->fetchAll();
    }

    /**
     * BARU: Ambil satu review by ID (untuk cek hak akses delete)
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }


    /**
     * MODIFIKASI: Menyimpan review dari user yang login
     * (Menyimpan user_id, BUKAN user_name)
     */
    public function create($data) {
        // 'user_name' diset NULL karena kita pakai user_id
        $sql = "INSERT INTO {$this->table} (destination_id, user_id, user_name, rating, comment) 
                VALUES (?, ?, NULL, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            $data['destination_id'],
            $data['user_id'], // Data baru dari controller
            $data['rating'],
            $data['comment']
        ]);
        if ($ok) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * BARU: Hapus review berdasarkan ID
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}