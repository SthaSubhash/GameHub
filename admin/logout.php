<?php
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['flash'] = "Admin has been logged out.";
header("Location: login.php");
exit;