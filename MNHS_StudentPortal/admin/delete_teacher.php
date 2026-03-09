<?php
session_start();

// 1. Check if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require '../config.php'; // DB connection

// 2. Get teacher ID from URL
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$teacher_id = $_GET['id'];

// 3. Delete teacher from database
$stmt = $conn->prepare("DELETE FROM teachers WHERE id=?");
$stmt->bind_param("i", $teacher_id);

if($stmt->execute()){
    header("Location: dashboard.php"); // redirect back to dashboard
    exit;
} else {
    echo "Failed to delete teacher.";
}
?>