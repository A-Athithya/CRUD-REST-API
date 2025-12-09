<?php
require_once "../../config/headers.php";
require_once "../../config/database.php";
require_once "../../classes/Patient.php";

$patient_id = $_GET['id'] ?? null;

if (!$patient_id) {
    echo json_encode(["error" => "ID is required in URL"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

$patient = new Patient($conn);
$patient->id = $patient_id;

if ($patient->delete()) {
    echo json_encode(["message" => "Patient deleted"]);
} else {
    echo json_encode(["error" => "Delete failed"]);
}
