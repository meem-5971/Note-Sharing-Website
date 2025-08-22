<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$user_id = require_login();
$payload = json_decode(file_get_contents("php://input"), true);
$content = isset($payload["content"]) ? trim($payload["content"]) : "";

if ($content === "") {
    respond(["ok"=>false, "error"=>"Content is required"], 400);
}

$stmt = $conn->prepare("INSERT INTO community_posts (user_id, content) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $content);
if (!$stmt->execute()) {
    respond(["ok"=>false, "error"=>"DB error: ".$conn->error], 500);
}
$post_id = $stmt->insert_id;
$stmt->close();

$q = $conn->prepare("SELECT p.id, p.content, p.created_at, u.username FROM community_posts p JOIN users u ON p.user_id=u.id WHERE p.id=?");
$q->bind_param("i", $post_id);
$q->execute();
$res = $q->get_result()->fetch_assoc();
$q->close();

respond(["ok"=>true, "post"=>$res]);
?>