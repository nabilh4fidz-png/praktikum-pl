<?php
// File: app/factories/DestinationFactory.php
require_once __DIR__ . '/BaseFactory.php';

/**
 * Adaptasi dari DoctorFactory (4 methods)
 */
class DestinationFactory extends BaseFactory {

    protected $categoryIds;
    protected $districtIds;
    protected $facilityIds;

    public function __construct(PDO $db) {
        parent::__construct($db);
        $this->categoryIds = $this->db->query("SELECT id FROM categories")->fetchAll(PDO::FETCH_COLUMN);
        $this->districtIds = $this->db->query("SELECT id FROM districts")->fetchAll(PDO::FETCH_COLUMN);
        $this->facilityIds = $this->db->query("SELECT id FROM facilities")->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * 1. create()
     */
    public function create() {
        $name = "Destinasi " . $this->fakerName(); // Adaptasi data
        $address = $this->fakerAddress();
        $desc = $this->fakerText(100);
        $catId = $this->categoryIds[array_rand($this->categoryIds)];
        $distId = $this->districtIds[array_rand($this->districtIds)];

        try {
            $stmt = $this->db->prepare("INSERT INTO destinations (name, address, description, category_id, district_id, deleted_at) VALUES (?, ?, ?, ?, ?, NULL)");
            $stmt->execute([$name, $address, $desc, $catId, $distId]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            echo $e->getMessage() . "\n";
            return false;
        }
    }

    /**
     * 2. createMany()
     */
    public function createMany($count) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->create();
        }
        return $ids;
    }

    /**
     * 3. createByCategory (adaptasi from createBySpecialization)
     */
    public function createByCategory($categoryId, $count = 1) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $name = "Destinasi Kategori " . $this->fakerName();
            $address = $this->fakerAddress();
            $desc = $this->fakerText(100);
            $distId = $this->districtIds[array_rand($this->districtIds)];

            $stmt = $this->db->prepare("INSERT INTO destinations (name, address, description, category_id, district_id, deleted_at) VALUES (?, ?, ?, ?, ?, NULL)");
            $stmt->execute([$name, $address, $desc, $categoryId, $distId]);
            $ids[] = $this->db->lastInsertId();
        }
        return ($count == 1) ? $ids[0] : $ids;
    }
    
    /**
     * 4. createWithFacilities (adaptasi from createWithSchedule)
     */
    public function createWithFacilities(array $facilityIds, $count = 1) {
        $destId = $this->create();
        
        $stmt = $this->db->prepare("INSERT INTO destination_facilities (destination_id, facility_id) VALUES (?, ?)");
        foreach ($facilityIds as $facId) {
            if (in_array($facId, $this->facilityIds)) {
                $stmt->execute([$destId, $facId]);
            }
        }
        return $destId;
    }
}
