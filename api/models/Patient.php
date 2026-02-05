<?php
class Patient {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllPatients() {
        return $this->conn->query("SELECT * FROM patients");
    }

    public function getPatientById($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM patients WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function createPatient($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO patients (name, age, gender, phone)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "siss",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone']
        );

        return $stmt->execute(); // ✅ returns true / false
    }

    public function updatePatient($id, $data) {
        $stmt = $this->conn->prepare(
            "UPDATE patients 
             SET name=?, age=?, gender=?, phone=? 
             WHERE id=?"
        );

        $stmt->bind_param(
            "sissi",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone'],
            $id
        );

        return $stmt->execute(); // ✅ true / false
    }

public function deletePatient($id) {
    $stmt = $this->conn->prepare(
        "DELETE FROM patients WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->affected_rows; // 👈 key change
}

}
