<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require '../config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<h1>Admin Dashboard</h1>

<a href="add_student.php">Add Student</a>
<a href="add_teacher.php">Add Teacher</a>
<a href="logout.php">Logout</a>

<!-- STUDENTS SECTION -->
<h2>Students</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Student ID</th>
<th>Name</th>
<th>Year</th>
<th>Password</th>
<th>Action</th>
</tr>

<?php
// returns all rows from students table
$students = $conn->query("SELECT * FROM students");

while($row = $students->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['student_id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['year_level']; ?></td>
<td><?php echo $row['password']; ?></td>

<td>
<a href="edit_student.php?id=<?php echo $row['id']; ?>">Update</a>
<a href="delete_student.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>


<!-- TEACHERS SECTION -->
<h2>Teachers</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Teacher ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Password</th>
<th>Action</th>
</tr>

<?php
$teachers = $conn->query("SELECT * FROM teachers");

while($row = $teachers->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['teacher_id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['password']; ?></td>

<td>
<a href="edit_teacher.php?id=<?php echo $row['id']; ?>">Update</a>
<a href="delete_teacher.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>