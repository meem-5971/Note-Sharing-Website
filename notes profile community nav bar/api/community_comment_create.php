<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$user_id = require_login();
$payload = json_decode(file_get_contents("php://input"), true);
$post_id = isset($payload["post_id"]) ? intval($payload["post_id"]) : 0;
$comment = isset($payload["comment"]) ? trim($payload["comment"]) : "";

if ($post_id <= 0 || $comment === "") {
    respond(["ok"=>false, "error"=>"post_id and comment are required"], 400);
}

$stmt = $conn->prepare("INSERT INTO community_comments (post_id, user_id, comment) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $post_id, $user_id, $comment);
if (!$stmt->execute()) {
    respond(["ok"=>false, "error"=>"DB error: ".$conn->error], 500);
}
$cid = $stmt->insert_id;
$stmt->close();

$q = $conn->prepare("SELECT c.id, c.comment, c.created_at, u.username 
                     FROM community_comments c JOIN users u ON c.user_id=u.id 
                     WHERE c.id=?");
$q->bind_param("i", $cid);
$q->execute();
$res = $q->get_result()->fetch_assoc();
$q->close();

respond(["ok"=>true, "comment"=>$res]);
?>