<?php

/**
 * Class Validator Sederhana dengan Builder Pattern
 * Memenuhi permintaan 6 rules baru.
 */
class Validator {
    protected $db;
    protected $data;
    protected $errors = [];
    protected $currentField;
    protected $currentFieldName;

    public function __construct(array $data) {
        // Ambil koneksi PDO global dari database.php
        global $pdo; 
        if (!$pdo) {
            die("Koneksi database (PDO) tidak ditemukan.");
        }
        $this->db = $pdo;
        $this->data = $data;
    }

    /**
     * Metode static untuk memulai validasi (Builder)
     */
    public static function make(array $data) {
        return new self($data);
    }

    /**
     * Memilih field yang akan divalidasi
     */
    public function field($fieldName, $label = null) {
        $this->currentField = $fieldName;
        $this->currentFieldName = $label ?? $fieldName; // Label yang lebih 'manusiawi'
        return $this; // Memungkinkan chaining
    }

    /**
     * Rule: Wajib diisi
     */
    public function required() {
        if (empty($this->data[$this->currentField])) {
            $this->addError("Bidang '{$this->currentFieldName}' wajib diisi.");
        }
        return $this;
    }

    // --- 6 RULES BARU DARI SOAL 1 ---

    /**
     * 1. Rule: numeric()
     */
    public function numeric() {
        if (!empty($this->data[$this->currentField]) && !is_numeric($this->data[$this->currentField])) {
            $this->addError("Bidang '{$this->currentFieldName}' harus berupa angka.");
        }
        return $this;
    }

    /**
     * 2. Rule: between($min, $max)
     */
    public function between($min, $max) {
        $value = $this->data[$this->currentField] ?? null;
        if ($value !== null && (is_numeric($value))) {
            if ($value < $min || $value > $max) {
                $this->addError("Bidang '{$this->currentFieldName}' harus di antara $min dan $max.");
            }
        }
        return $this;
    }

    /**
     * 3. Rule: in($array)
     */
    public function in(array $whitelist) {
        if (!empty($this->data[$this->currentField]) && !in_array($this->data[$this->currentField], $whitelist)) {
            $this->addError("Bidang '{$this->currentFieldName}' memiliki nilai yang tidak valid.");
        }
        return $this;
    }

    /**
     * 4. Rule: unique($table, $column, $exceptId)
     */
    public function unique($table, $column, $exceptId = null) {
        $value = $this->data[$this->currentField] ?? null;
        if (empty($value)) return $this;

        try {
            $sql = "SELECT COUNT(*) as count FROM `{$table}` WHERE `{$column}` = ?";
            $params = [$value];

            if ($exceptId !== null) {
                $sql .= " AND id != ?";
                $params[] = $exceptId;
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result && $result['count'] > 0) {
                $this->addError("Bidang '{$this->currentFieldName}' dengan nilai '{$value}' sudah ada.");
            }
        } catch (PDOException $e) {
            $this->addError("Error database saat validasi unique: " . $e->getMessage());
        }
        return $this;
    }

    /**
     * 5. Rule: confirmed($field)
     */
    public function confirmed($confirmFieldKey = '_confirmation') {
        $field = $this->currentField;
        $confirmField = $field . $confirmFieldKey;

        if (!isset($this->data[$confirmField]) || $this->data[$field] !== $this->data[$confirmField]) {
            $this->addError("Bidang '{$this->currentFieldName}' tidak sama dengan bidang konfirmasi.");
        }
        return $this;
    }

    /**
     * 6. Rule: dateFormat($format)
     */
    public function dateFormat($format = 'Y-m-d') {
        $value = $this->data[$this->currentField] ?? null;
        if (empty($value)) return $this;

        $d = DateTime::createFromFormat($format, $value);
        if (!($d && $d->format($format) === $value)) {
            $this->addError("Bidang '{$this->currentFieldName}' harus berformat $format.");
        }
        return $this;
    }

    // --- Metode Helper ---

    protected function addError($message) {
        if (!in_array($message, $this->errors[$this->currentField] ?? [])) {
             $this->errors[$this->currentField][] = $message;
        }
    }

    public function fails() {
        return !empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }
}
