<?php
// api/config.php
session_start();

$DB_HOST = "localhost";
$DB_USER = "root"; // XAMPP default
$DB_PASS = "";     // XAMPP default blank
$DB_NAME = "notes_app";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["ok"=>false, "error"=>"Database connection failed: ".$conn->connect_error]));
}

header("Content-Type: application/json");
?>
