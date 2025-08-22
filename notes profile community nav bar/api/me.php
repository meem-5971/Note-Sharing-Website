<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";
if (isset($_SESSION["user_id"])) {
    respond(["ok"=>true, "user"=>["id"=>$_SESSION["user_id"], "username"=>$_SESSION["username"], "email"=>$_SESSION["email"]]]);
} else {
    respond(["ok"=>false, "user"=>null]);
}
?>
