<?php
require_once __DIR__ . '/../core/Model.php';

class User extends Model {
    protected $table = 'users';

    /**
     * Ambil semua user dengan role 'manager'
     */
    public function getManagers() {
        try {
            $stmt = $this->db->prepare("SELECT id, name, email FROM {$this->table} WHERE role = 'manager'");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
