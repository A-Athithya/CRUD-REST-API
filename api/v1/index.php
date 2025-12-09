<?php
require_once "../../config/headers.php";

$endpoint = explode("/", $_SERVER["REQUEST_URI"]);
echo json_encode(["message" => "API v1 Running", "endpoint" => $endpoint]);
