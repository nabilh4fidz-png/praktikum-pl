<?php
// File: app/factories/UserFactory.php
require_once __DIR__ . '/BaseFactory.php';

/**
 * Adaptasi dari PatientFactory
 */
class UserFactory extends BaseFactory {

    public function create() {
        $name = $this->fakerName();
        $email = $this->fakerEmail($name);
        $phone = $this->fakerPhone();

        try {
            $stmt = $this->db->prepare("INSERT INTO users (name, email, phone) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $phone]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return $this->create(); // Coba lagi jika email duplikat
            }
            echo $e->getMessage() . "\n";
            return false;
        }
    }

    public function createMany($count) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->create();
        }
        return $ids;
    }
}
