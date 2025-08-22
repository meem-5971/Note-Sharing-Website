<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/utils.php";

$search = $_GET["q"] ?? ""; // Search query for title
$topic = $_GET["topic"] ?? ""; // Topic filter

$params = [];
$sql = "SELECT n.id, n.title, n.content, n.file_path, n.created_at,
               t.name AS topic, u.username AS author, n.user_id, COUNT(v.note_id) AS views
        FROM notes n
        JOIN topics t ON t.id = n.topic_id
        JOIN users u ON u.id = n.user_id
        LEFT JOIN views v ON v.note_id = n.id
        WHERE 1=1";

if ($search) {
    $sql .= " AND n.title LIKE ?";
    $params[] = "%" . $search . "%";
}

if ($topic) {
    $sql .= " AND t.name = ?";
    $params[] = $topic;
}

// Make sure views are counted correctly
$sql .= " GROUP BY n.id ORDER BY n.created_at DESC";

$stmt = $conn->prepare($sql);

if (count($params) > 0) {
    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$res = $stmt->get_result();
$out = [];
while($r = $res->fetch_assoc()) {
    $out[] = $r;
}

respond(["ok" => true, "notes" => $out]);
?>
