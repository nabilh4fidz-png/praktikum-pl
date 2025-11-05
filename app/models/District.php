<?php

require_once __DIR__ . '/../core/Model.php';

class District extends Model {
    protected $table = 'districts';

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY name");
        return $stmt->fetchAll();
    }
}