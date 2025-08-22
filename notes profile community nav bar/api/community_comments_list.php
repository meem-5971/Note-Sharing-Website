<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$post_id = isset($_GET["post_id"]) ? intval($_GET["post_id"]) : 0;
if ($post_id <= 0) {
    respond(["ok"=>false, "error"=>"Invalid post_id"], 400);
}

$stmt = $conn->prepare("SELECT c.id, c.comment, c.created_at, u.username 
                        FROM community_comments c 
                        JOIN users u ON c.user_id=u.id 
                        WHERE c.post_id=? ORDER BY c.created_at ASC");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$res = $stmt->get_result();
$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}
$stmt->close();

respond(["ok"=>true, "comments"=>$rows]);
?>