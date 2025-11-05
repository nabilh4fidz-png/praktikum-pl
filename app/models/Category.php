<?php

require_once __DIR__ . '/../core/Model.php';

class Category extends Model {
    protected $table = 'categories';

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY name");
        return $stmt->fetchAll();
    }
}