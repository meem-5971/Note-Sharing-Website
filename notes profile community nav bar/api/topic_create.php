<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";
$user_id = require_login();

$name = $_POST["name"] ?? "";
$name = trim($name);
if ($name === "") respond(["ok"=>false, "error"=>"Missing topic name"], 400);

// OPTIONAL: clean() দরকার নেই, কারণ আমরা prepared statement ব্যবহার করছি, তবে চাইলে রাখতে পারো
// $name = clean($conn, $name);

// 1) আগে থেকেই আছে কি না দেখে নাও (UNIQUE hit কমাবে)
$sel = $conn->prepare("SELECT id FROM topics WHERE name = ?");
$sel->bind_param("s", $name);
$sel->execute();
$existing = $sel->get_result()->fetch_assoc();
if ($existing) {
    respond(["ok"=>true, "topic"=>["id"=>$existing["id"], "name"=>$name]]);
}

// 2) insert ট্রাই করো
$stmt = $conn->prepare("INSERT INTO topics (name, created_by) VALUES (?, ?)");
$stmt->bind_param("si", $name, $user_id);

if ($stmt->execute()) {
    respond(["ok"=>true, "topic"=>["id"=>$stmt->insert_id, "name"=>$name]]);
}

// 3) ডুপ্লিকেট/ফরেনকি ইত্যাদি error কোড হ্যান্ডলিং
$errno = $conn->errno;
/*
  1062 = Duplicate entry (UNIQUE constraint)
  1452 = Cannot add or update a child row: a foreign key constraint fails
*/
if ($errno === 1062) {
    // race condition: কেউ এর মধ্যে add করে ফেলেছে—id বের করে ফেরত দাও
    $q = $conn->prepare("SELECT id FROM topics WHERE name=?");
    $q->bind_param("s", $name);
    $q->execute();
    $id = $q->get_result()->fetch_assoc()["id"] ?? null;
    respond(["ok"=>true, "topic"=>["id"=>$id, "name"=>$name]]);
} elseif ($errno === 1452) {
    respond(["ok"=>false, "error"=>"Invalid user (foreign key). Please re-login."], 400);
}

// generic error
respond(["ok"=>false, "error"=>"Failed to create topic: ".$conn->error], 500);


?>
