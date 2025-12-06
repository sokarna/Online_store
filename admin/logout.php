<?php
session_start();

// Destroy only admin session
unset($_SESSION["admin_id"]);
unset($_SESSION["admin_name"]);

// Or destroy all sessions
session_destroy();

// Redirect to admin login page
header("Location: admin.php");
exit();
