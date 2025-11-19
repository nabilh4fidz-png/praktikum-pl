<?php

require_once __DIR__ . '/../core/Model.php';

class Destination extends Model {
    protected $table = 'destinations';
    // Cache of columns for the table to avoid repeated DESCRIBE queries
    private $columnsCache = null;

    /**
     * Check whether the table has a specific column.
     * Caches the column list on first call.
     */
    private function hasColumn($name) {
        if ($this->columnsCache === null) {
            try {
                $stmt = $this->db->prepare("SHOW COLUMNS FROM {$this->table}");
                $stmt->execute();
                $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $map = [];
                foreach ($cols as $c) { $map[$c] = true; }
                $this->columnsCache = $map;
            } catch (Exception $e) {
                // If query fails, assume no columns
                $this->columnsCache = [];
            }
        }
        return isset($this->columnsCache[$name]);
    }

    /**
     * Mengambil data dengan Pagination, Search, Filter, dan Sorting
     */
    public function getAll($page = 1, $limit = 5, $search = null, $filter_category = null, $sort_column = 'd.created_at', $sort_order = 'DESC', $only_verified = true) {
        $offset = ($page - 1) * $limit;
        
        // Base FROM / JOIN clauses. If manager_user_id column exists, LEFT JOIN users to get manager info
    $sql_clauses = "FROM {$this->table} d
            JOIN categories c ON d.category_id = c.id
            JOIN districts dt ON d.district_id = dt.id";

        if ($this->hasColumn('manager_user_id')) {
            $sql_clauses .= " LEFT JOIN users u ON d.manager_user_id = u.id";
        }

        $sql_clauses .= " WHERE d.deleted_at IS NULL";
        
        $params = [];
        
        if (!empty($search)) {
            $sql_clauses .= " AND d.name LIKE ?";
            $params[] = "%$search%";
        }
        
        if (!empty($filter_category)) {
            $sql_clauses .= " AND d.category_id = ?";
            $params[] = $filter_category;
        }

        if ($only_verified && $this->hasColumn('is_verified')) {
            $sql_clauses .= " AND (d.is_verified = 1 OR d.is_verified IS NULL)";
        }

        // Pemetaan alias ke nama kolom SQL asli
        $column_map = [
            'name' => 'd.name',
            'category_name' => 'c.name',
            'district_name' => 'dt.name',
            'address' => 'd.address',
            'd.created_at' => 'd.created_at'
        ];
        
        $safe_sort_column = $column_map[$sort_column] ?? 'd.created_at';
        
        $select_extra = "";
        if ($this->hasColumn('manager_user_id')) {
            $select_extra = ", u.name as manager_name, u.email as manager_email";
        }

     // ensure there's a space between select extras and FROM clause
     $sql = "SELECT d.*, c.name as category_name, dt.name as district_name" . $select_extra . ' ' .
         $sql_clauses 
         . " ORDER BY $safe_sort_column $sort_order LIMIT ? OFFSET ?";
        
        $params[] = (int) $limit;
        $params[] = (int) $offset;
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $k => $v) {
            $stmt->bindValue($k + 1, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Menghitung total data dengan Search dan Filter
     */
    public function getTotalCount($search = null, $filter_category = null, $only_verified = true) {
        $sql = "SELECT COUNT(d.id) as total FROM {$this->table} d WHERE d.deleted_at IS NULL";
        $params = [];
        if (!empty($search)) {
            $sql .= " AND d.name LIKE ?";
            $params[] = "%$search%";
        }
        if (!empty($filter_category)) {
            $sql .= " AND d.category_id = ?";
            $params[] = $filter_category;
        }
        if ($only_verified && $this->hasColumn('is_verified')) {
            $sql .= " AND (d.is_verified = 1 OR d.is_verified IS NULL)";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT d.*, c.name as category_name, dt.name as district_name
            FROM {$this->table} d
            JOIN categories c ON d.category_id = c.id
            JOIN districts dt ON d.district_id = dt.id
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        $destination = $stmt->fetch();
            // Build SQL with optional manager join if column exists
            $select_extra = '';
            $join_extra = '';
            if ($this->hasColumn('manager_user_id')) {
                $select_extra = ', u.name as manager_name, u.email as manager_email, d.manager_user_id';
                $join_extra = ' LEFT JOIN users u ON d.manager_user_id = u.id';
            }

            $sql = "SELECT d.*, c.name as category_name, dt.name as district_name" . $select_extra . "
                FROM {$this->table} d
                JOIN categories c ON d.category_id = c.id
                JOIN districts dt ON d.district_id = dt.id" . $join_extra . "
                WHERE d.id = ?";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $destination = $stmt->fetch();

            if ($destination) {
                $stmt_fac = $this->db->prepare("SELECT facility_id FROM destination_facilities WHERE destination_id = ?");
                $stmt_fac->execute([$id]);
                $facilities = $stmt_fac->fetchAll(PDO::FETCH_COLUMN);
                $destination['facilities'] = $facilities;
            }

            return $destination;
    }

    public function create($data) {
        try {
            $this->db->beginTransaction();
            // Build insert dynamically to support optional manager_user_id and is_verified
            $columns = ['name','address','description','category_id','district_id'];
            $values = [ $data['name'], $data['address'], $data['description'], $data['category_id'], $data['district_id'] ];

            if (!empty($data['manager_user_id']) && $this->hasColumn('manager_user_id')) {
                $columns[] = 'manager_user_id';
                $values[] = $data['manager_user_id'];
            }
            if (array_key_exists('is_verified', $data) && $this->hasColumn('is_verified')) {
                $columns[] = 'is_verified';
                $values[] = $data['is_verified'];
            }

            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            $colList = implode(', ', $columns);
            $sql = "INSERT INTO {$this->table} ($colList) VALUES ($placeholders)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            $destination_id = $this->db->lastInsertId();
            if (!empty($data['facilities'])) {
                $sql_fac = "INSERT INTO destination_facilities (destination_id, facility_id) VALUES (?, ?)";
                $stmt_fac = $this->db->prepare($sql_fac);
                foreach ($data['facilities'] as $facility_id) {
                    $stmt_fac->execute([$destination_id, $facility_id]);
                }
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data) {
        try {
            $this->db->beginTransaction();
            // Build update dynamically to include optional fields
            $setParts = [
                'name = ?', 'address = ?', 'description = ?', 'category_id = ?', 'district_id = ?'
            ];
            $values = [ $data['name'], $data['address'], $data['description'], $data['category_id'], $data['district_id'] ];

            if (array_key_exists('manager_user_id', $data) && $this->hasColumn('manager_user_id')) {
                $setParts[] = 'manager_user_id = ?';
                $values[] = $data['manager_user_id'];
            }
            if (array_key_exists('is_verified', $data) && $this->hasColumn('is_verified')) {
                $setParts[] = 'is_verified = ?';
                $values[] = $data['is_verified'];
            }

            $sql = "UPDATE {$this->table} SET " . implode(', ', $setParts) . " WHERE id = ?";
            $values[] = $id;
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            $stmt_del = $this->db->prepare("DELETE FROM destination_facilities WHERE destination_id = ?");
            $stmt_del->execute([$id]);
            if (!empty($data['facilities'])) {
                $sql_fac = "INSERT INTO destination_facilities (destination_id, facility_id) VALUES (?, ?)";
                $stmt_fac = $this->db->prepare($sql_fac);
                foreach ($data['facilities'] as $facility_id) {
                    $stmt_fac->execute([$id, $facility_id]);
                }
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    // --- FUNGSI RECYCLE BIN (Tugas 7 Asli) ---
    public function softDelete($id) {
        $sql = "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function getAllDeleted() {
        $stmt = $this->db->query("
            SELECT d.*, c.name as category_name, dt.name as district_name
            FROM {$this->table} d
            JOIN categories c ON d.category_id = c.id
            JOIN districts dt ON d.district_id = dt.id
            WHERE d.deleted_at IS NOT NULL
            ORDER BY d.deleted_at DESC
        ");
        return $stmt->fetchAll();
        
    }

    public function forceDelete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    // --- FUNGSI RECYCLE BIN ENHANCEMENT (Soal 3) ---

    /**
     * A. Auto-Delete
     */
    public function autoDeleteOld($days = 30) {
        $sql = "DELETE FROM {$this->table} 
                WHERE deleted_at IS NOT NULL 
                AND deleted_at <= NOW() - INTERVAL ? DAY";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$days]);
        return $stmt->rowCount();
    }

    /**
     * B. Bulk Restore
     */
    public function restoreBulk(array $ids) {
        if (empty($ids)) return 0;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "UPDATE {$this->table} SET deleted_at = NULL WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);
        return $stmt->rowCount();
    }

    /**
     * B. Bulk Force Delete
     */
    public function forceDeleteBulk(array $ids) {
        if (empty($ids)) return 0;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "DELETE FROM {$this->table} WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);
        return $stmt->rowCount();
    }

    /**
     * Set is_verified flag for a destination (if column exists)
     */
    public function setVerified($id, $value = 1) {
        if (!$this->hasColumn('is_verified')) return false;
        $sql = "UPDATE {$this->table} SET is_verified = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$value, $id]);
    }
}
