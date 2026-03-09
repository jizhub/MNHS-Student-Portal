<?php
session_start();

if(!isset($_SESSION['students'])){
    header("Location: login.php");
    exit;
}

require '../config.php';
?>