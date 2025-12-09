<?php
require_once "../../config/headers.php";
require_once "../../config/database.php";
require_once "../../classes/Patient.php";

$data = json_decode(file_get_contents("php://input"), true);

$patient_id = $_GET['id'] ?? null;

if (!$patient_id) {
    echo json_encode(["error" => "ID is required in URL"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$patient = new Patient($conn);

$patient->id = $patient_id; 
$patient->name = $data['name'];
$patient->age = $data['age'];
$patient->gender = $data['gender'];
$patient->phone = $data['phone'];

if ($patient->update()) {
    echo json_encode(["message" => "Updated successfully"]);
} else {
    echo json_encode(["error" => "Update failed"]);
}
