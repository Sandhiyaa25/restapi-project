<?php
class PatientController {
    private $model;

    public function __construct($db) {
        $this->model = new Patient($db);
    }

    public function index() {
        $result = $this->model->getAllPatients();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        Response::json(200, [
            "status" => true,
            "message" => "Patients fetched successfully",
            "data" => $data
        ]);
    }

    public function show($id) {
        if (!is_numeric($id)) {
            Response::json(400, [
                "status" => false,
                "message" => "Invalid patient ID"
            ]);
        }

        $result = $this->model->getPatientById($id);

        if ($result->num_rows === 0) {
            Response::json(404, [
                "status" => false,
                "message" => "Patient not found"
            ]);
        }

        Response::json(200, [
            "status" => true,
            "data" => $result->fetch_assoc()
        ]);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            Response::json(400, [
                "status" => false,
                "message" => "Invalid JSON"
            ]);
        }

        if (empty($data['name']) || empty($data['phone'])) {
            Response::json(422, [
                "status" => false,
                "message" => "Name and phone are required"
            ]);
        }

        if (!preg_match('/^[0-9]{10}$/', $data['phone'])) {
            Response::json(422, [
                "status" => false,
                "message" => "Invalid phone number"
            ]);
        }

        $success = $this->model->createPatient($data);

        if (!$success) {
            Response::json(500, [
                "status" => false,
                "message" => "Failed to create patient"
            ]);
        }

        Response::json(201, [
            "status" => true,
            "message" => "Patient created successfully"
        ]);
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            Response::json(400, [
                "status" => false,
                "message" => "Invalid JSON"
            ]);
        }

        $success = $this->model->updatePatient($id, $data);

        if (!$success) {
            Response::json(404, [
                "status" => false,
                "message" => "Patient not found or update failed"
            ]);
        }

        Response::json(200, [
            "status" => true,
            "message" => "Patient updated successfully"
        ]);
    }
    
public function destroy($id) {
    $deletedRows = $this->model->deletePatient($id);

    if ($deletedRows === 0) {
        Response::json(404, [
            "status" => false,
            "message" => "Patient not found"
        ]);
    }

    Response::json(200, [
        "status" => true,
        "message" => "Patient deleted successfully"
    ]);
}

}
