<?php

require_once __DIR__ . '/../core/Model.php';

class Facility extends Model {
    protected $table = 'facilities';

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY name");
        return $stmt->fetchAll();
    }
}