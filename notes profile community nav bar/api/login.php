<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$input = json_decode(file_get_contents("php://input"), true);
$email = $input["email"] ?? "";
$pass = $input["password"] ?? "";

if (!$email || !$pass) respond(["ok"=>false, "error"=>"Missing credentials"], 400);

$email = clean($conn, $email);

$stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if ($user && password_verify($pass, $user["password"])) {
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["username"] = $user["username"];
    respond(["ok"=>true, "user"=>["id"=>$user["id"], "username"=>$user["username"], "email"=>$user["email"]]]);
} else {
    respond(["ok"=>false, "error"=>"Invalid email or password"], 401);
}
?>
