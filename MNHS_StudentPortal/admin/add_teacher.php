<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require '../config.php';

if(isset($_POST['save'])){

    $teacher_id = $_POST['teacher_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $password = $_POST['password'];
    // $password = md5($_POST['password']);

    $stmt = $conn->prepare("INSERT INTO teachers (teacher_id, fullname, email, subject, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $teacher_id, $fullname, $email, $subject, $password);

    if($stmt->execute()){
        header("Location: dashboard.php");
        exit;
    }else{
        echo "Error adding teacher.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Teacher</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<h2>Add Teacher</h2>

<form method="POST">

<label>Teacher ID</label>
<input type="text" name="teacher_id" required>

<label>Full Name</label>
<input type="text" name="fullname" required>

<label>Email</label>
<input type="text" name="email" required>

<label>Subject</label>
<select name="subject">
<option value="math">Mathematics</option>
<option value="science">Art and Life Science</option>
</select>

<label>Password</label>
<input type="text" name="password" required>

<br><br>

<button type="submit" name="save">Save Teacher Record</button>

</form>

</body>
</html>