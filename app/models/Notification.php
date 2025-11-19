<?php
require_once __DIR__ . '/../core/Model.php';

class Notification extends Model {
    protected $table = 'notifications';

    // Ensure table exists (safe to call multiple times)
    private function ensureTable() {
        $sql = "CREATE TABLE IF NOT EXISTS `notifications` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `actor_id` INT NULL,
            `type` VARCHAR(100) DEFAULT NULL,
            `message` TEXT,
            `data` TEXT,
            `is_read` TINYINT(1) NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $this->db->exec($sql);
    }

    public function create($user_id, $actor_id, $type, $message, $data = null) {
        $this->ensureTable();
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (user_id, actor_id, type, message, data) VALUES (?, ?, ?, ?, ?)");
        $json = $data !== null ? json_encode($data) : null;
        $stmt->execute([$user_id, $actor_id, $type, $message, $json]);
        return $this->db->lastInsertId();
    }

    public function getByUser($user_id) {
        $this->ensureTable();
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['data'] = $r['data'] ? json_decode($r['data'], true) : null;
        }
        return $rows;
    }

    public function markRead($id) {
        $this->ensureTable();
        $stmt = $this->db->prepare("UPDATE {$this->table} SET is_read = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function countUnread($user_id) {
        $this->ensureTable();
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM {$this->table} WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        $r = $stmt->fetch();
        return (int)($r['cnt'] ?? 0);
    }
}
