<?php
session_start();       // session চালু করো

// সব session data clear করো
$_SESSION = [];
session_unset();
session_destroy();

// index.php তে পাঠাও
header("Location: ../index.php");
exit();
