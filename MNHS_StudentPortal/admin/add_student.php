<?php
session_start();

// Session Protection: Only allow access if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

//loads DB connection
require '../config.php';

if(isset($_POST['save'])){

    $student_id = $_POST['student_id'];
    $fullname = $_POST['fullname'];
    $year_level = $_POST['year_level'];
      $password = $_POST['password'];
    // $password = md5($_POST['password']);

    $stmt = $conn->prepare("INSERT INTO students (student_id, fullname, year_level, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $student_id, $fullname, $year_level, $password);

    if($stmt->execute()){
        header("Location: dashboard.php");
        exit;
    }else{
        echo "Error adding student.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<h2>Add Student</h2>

<form method="POST">

<label>Student ID</label>
<input type="text" name="student_id" required>

<label>Full Name</label>
<input type="text" name="fullname" required>

<label>Year Level</label>
<select name="year_level">
<option value="1">1st Year</option>
<option value="2">2nd Year</option>
<option value="3">3rd Year</option>
<option value="4">4th Year</option>
</select>

<label>Password</label>
<input type="text" name="password" required>

<br><br>

<button type="submit" name="save">Save Student Record</button>

</form>

</body>
</html>