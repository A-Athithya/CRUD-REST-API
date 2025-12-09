<?php
require_once "../../config/headers.php";
require_once "../../config/database.php";
require_once "../../classes/Patient.php";

$db = new Database();
$conn = $db->connect();

$patient = new Patient($conn);
$result = $patient->getAll();

$data = [];
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $data[] = $row;
}

echo json_encode($data);
