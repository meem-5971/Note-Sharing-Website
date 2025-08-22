<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/utils.php";

$note_id = $_GET["id"] ?? null;

if (!$note_id) {
    respond(["ok" => false, "error" => "Missing note ID"], 400);
}

// Track view (Insert into views table)
$user_id = require_login();  // Assuming require_login() returns current user ID

// Insert the view into the views table to track the view count
$stmt = $conn->prepare("INSERT INTO views (note_id, user_id) VALUES (?, ?)");
$stmt->bind_param("ii", $note_id, $user_id);
$stmt->execute();

// Return the file path of the PDF
$stmt = $conn->prepare("SELECT file_path FROM notes WHERE id = ?");
$stmt->bind_param("i", $note_id);
$stmt->execute();
$res = $stmt->get_result();
$note = $res->fetch_assoc();

if ($note) {
    // Ensure the file path is relative to the root or public directory
    $baseUrl = "http://localhost/quiz/";  // Assuming this is your base URL for the project
    $filePath = $baseUrl . $note["file_path"];  // Prepend the base URL to the file path
    respond(["ok" => true, "file_path" => $filePath]);
} else {
    respond(["ok" => false, "error" => "Note not found"], 404);
}
?>
