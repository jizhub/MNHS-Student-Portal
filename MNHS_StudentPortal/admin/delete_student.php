<?php
session_start();

// 1. Check if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require '../config.php'; // DB connection

// 2. Get student ID from URL
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$student_id = $_GET['id'];

// 3. Delete student from database
$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("i", $student_id);

if($stmt->execute()){
    header("Location: dashboard.php"); // redirect back to dashboard
    exit;
} else {
    echo "Failed to delete student.";
}
?>