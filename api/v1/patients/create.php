<?php
require_once "../../config/headers.php";
require_once "../../config/database.php";
require_once "../../classes/Patient.php";


$data = json_decode(file_get_contents("php://input"));

$db = new Database();
$conn = $db->connect();

$patient = new Patient($conn);

$patient->name = $data->name;
$patient->age = $data->age;
$patient->gender = $data->gender;
$patient->phone = $data->phone;

if ($patient->create()) {
    echo json_encode(["message" => "Patient created"]);
} else {
    echo json_encode(["error" => "Failed to create"]);
}
