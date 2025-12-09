<?php
require_once "../../config/headers.php";
require_once "../../config/database.php";
require_once "../../classes/Patient.php";


$db = new Database();
$conn = $db->connect();

$patient = new Patient($conn);
$patient->id = $_GET['id'] ?? 0;

$stmt = $patient->getSingle();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($row ?: ["error" => "Patient not found"]);
