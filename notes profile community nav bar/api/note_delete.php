<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";
$user_id = require_login();

$input = json_decode(file_get_contents("php://input"), true);
$note_id = (int)($input["note_id"] ?? 0);
if (!$note_id) respond(["ok"=>false, "error"=>"Missing note_id"], 400);

// ensure ownership
$chk = $conn->prepare("SELECT file_path FROM notes WHERE id=? AND user_id=?");
$chk->bind_param("ii", $note_id, $user_id);
$chk->execute();
$res = $chk->get_result();
$row = $res->fetch_assoc();
if (!$row) respond(["ok"=>false, "error"=>"Not found or not owner"], 403);

// delete (quizzes cascade via FK)
$del = $conn->prepare("DELETE FROM notes WHERE id=?");
$del->bind_param("i", $note_id);
$del->execute();

// delete file if present
if ($row["file_path"]) {
    $fp = __DIR__."/../".$row["file_path"];
    if (file_exists($fp)) @unlink($fp);
}

respond(["ok"=>true]);
?>
