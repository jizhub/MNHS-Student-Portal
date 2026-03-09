<?php
session_start();

// 1️⃣ Check if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require '../config.php'; // DB connection

// 2️⃣ Get teacher ID from URL
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$teacher_id = $_GET['id'];

// 3️⃣ Fetch existing teacher data
$stmt = $conn->prepare("SELECT * FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows != 1){
    echo "Teacher not found!";
    exit;
}

$teacher = $result->fetch_assoc();

// 4️⃣ Handle form submission
if(isset($_POST['update'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $password = $_POST['password']; // leave unhashed for now

    $update_stmt = $conn->prepare("UPDATE teachers SET fullname=?, email=?, subject=?, password=? WHERE id=?");
    $update_stmt->bind_param("ssssi", $fullname, $email, $subject, $password, $teacher_id);

    if($update_stmt->execute()){
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Failed to update teacher.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Teacher | MNHS Portal</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Edit Teacher</h1>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form action="" method="POST" class="edit-form">
    <div class="form-group">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($teacher['fullname']); ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($teacher['email']); ?>" required>
    </div>

    <div class="form-group">
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($teacher['subject']); ?>" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="text" id="password" name="password" value="<?php echo htmlspecialchars($teacher['password']); ?>" required>
    </div>

    <button type="submit" name="update" class="btn primary-btn">Update</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>