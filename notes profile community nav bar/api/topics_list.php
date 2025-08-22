<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$res = $conn->query("SELECT id, name FROM topics ORDER BY name");
$rows = [];
while($r = $res->fetch_assoc()) $rows[] = $r;
respond(["ok"=>true, "topics"=>$rows]);
?>
