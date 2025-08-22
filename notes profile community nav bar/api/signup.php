<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$input = json_decode(file_get_contents("php://input"), true);
$name = $input["name"] ?? "";
$email = $input["email"] ?? "";
$pass = $input["password"] ?? "";

if (!$name || !$email || !$pass) respond(["ok"=>false, "error"=>"Missing fields"], 400);

$name = clean($conn, $name);
$email = clean($conn, $email);
$hash = password_hash($pass, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss", $name, $email, $hash);

if ($stmt->execute()) {
    $_SESSION["user_id"] = $stmt->insert_id;
    $_SESSION["email"] = $email;
    $_SESSION["username"] = $name;
    respond(["ok"=>true, "user"=>["id"=>$stmt->insert_id, "username"=>$name, "email"=>$email]]);
} else {
    if (str_contains($conn->error, "Duplicate")) {
        respond(["ok"=>false, "error"=>"Email or username already exists"], 409);
    }
    respond(["ok"=>false, "error"=>"Failed to sign up: ".$conn->error], 500);
}
?>
