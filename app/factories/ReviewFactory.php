<?php
// File: app/factories/ReviewFactory.php
require_once __DIR__ . '/BaseFactory.php';

/**
 * Adaptasi dari AppointmentFactory (5 methods)
 */
class ReviewFactory extends BaseFactory {
    
    protected $userIds;
    protected $destinationIds;

    public function __construct(PDO $db) {
        parent::__construct($db);
        $this->userIds = $this->db->query("SELECT id FROM users")->fetchAll(PDO::FETCH_COLUMN);
        $this->destinationIds = $this->db->query("SELECT id FROM destinations WHERE deleted_at IS NULL")->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * 1. create()
     */
    public function create($data = []) {
        // Cek jika ID valid masih ada
        if (empty($this->destinationIds) || empty($this->userIds)) {
            echo "Tidak ada User atau Destinasi yang valid untuk membuat Review.\n";
            return false;
        }
        
        $destId = $data['destination_id'] ?? $this->destinationIds[array_rand($this->destinationIds)];
        $userId = $data['user_id'] ?? $this->userIds[array_rand($this->userIds)];
        $rating = $data['rating'] ?? rand(3, 5);
        $comment = $data['comment'] ?? $this->fakerComment();
        // Adaptasi data realistis: durasi 30-60 menit (tidak relevan), jadwal weekday 08-17 (diterapkan di BaseFactory)
        $createdAt = $data['created_at'] ?? $this->fakerDateTime();

        $stmt = $this->db->prepare("INSERT INTO reviews (destination_id, user_id, user_name, rating, comment, created_at) VALUES (?, ?, NULL, ?, ?, ?)");
        $stmt->execute([$destId, $userId, $rating, $comment, $createdAt]);
        return $this->db->lastInsertId();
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
     * 3. createForUser (adaptasi from createForPatient)
     */
    public function createForUser($userId, $count = 1) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->create(['user_id' => $userId]);
        }
        return ($count == 1) ? $ids[0] : $ids;
    }

    /**
     * 4. createForDestination (adaptasi from createForDoctor)
     */
    public function createForDestination($destinationId, $count = 1) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->create(['destination_id' => $destinationId]);
        }
        return ($count == 1) ? $ids[0] : $ids;
    }

    /**
     * 5. createInRange()
     */
    public function createInRange($dateStart, $dateEnd, $count = 1) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            // Gunakan fakerDateTime kustom kita yang sudah menghandle jam kerja
            $dateTime = $this->fakerDateTime($dateStart, $dateEnd);
            $ids[] = $this->create(['created_at' => $dateTime]);
        }
        return ($count == 1) ? $ids[0] : $ids;
    }
}
