<?php
session_start();
session_destroy();

header("Location: login.php"); // Location here will point to file where you want to redirect after logout.
exit;
?>