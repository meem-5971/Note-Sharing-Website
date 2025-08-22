<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$sql = "SELECT p.id, p.content, p.created_at, u.username,
        (SELECT COUNT(*) FROM community_comments c WHERE c.post_id=p.id) AS comments_count
        FROM community_posts p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC";
$result = $conn->query($sql);
$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
respond(["ok"=>true, "posts"=>$rows]);
?>