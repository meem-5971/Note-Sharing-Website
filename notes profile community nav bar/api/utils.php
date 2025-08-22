<?php
// api/utils.php
function respond($data, $code=200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}
function require_login() {
    if (!isset($_SESSION["user_id"])) {
        respond(["ok"=>false, "error"=>"Unauthorized"], 401);
    }
    return $_SESSION["user_id"];
}
function clean($conn, $s) {
    return mysqli_real_escape_string($conn, trim($s));
}
?>
