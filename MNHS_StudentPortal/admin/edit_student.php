<?php
session_start();

// 1️⃣ Check if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require '../config.php'; // DB connection

// 2️⃣ Get student ID from URL
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$student_id = $_GET['id'];

// 3️⃣ Fetch existing student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows != 1){
    echo "Student not found!";
    exit;
}

$student = $result->fetch_assoc();

// 4️⃣ Handle form submission
if(isset($_POST['update'])){
    $fullname = $_POST['fullname'];
    $year_level = $_POST['year_level'];
    $password = $_POST['password']; // leave unhashed for now

    $update_stmt = $conn->prepare("UPDATE students SET fullname=?, year_level=?, password=? WHERE id=?");
    $update_stmt->bind_param("sssi", $fullname, $year_level, $password, $student_id);

    if($update_stmt->execute()){
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Failed to update student.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student | MNHS Portal</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Edit Student</h1>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form action="" method="POST" class="edit-form">
    <div class="form-group">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($student['fullname']); ?>" required>
    </div>

    <div class="form-group">
        <label for="year_level">Year Level</label>
        <input type="text" id="year_level" name="year_level" value="<?php echo htmlspecialchars($student['year_level']); ?>" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="text" id="password" name="password" value="<?php echo htmlspecialchars($student['password']); ?>" required>
    </div>

    <button type="submit" name="update" class="btn primary-btn">Update</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>