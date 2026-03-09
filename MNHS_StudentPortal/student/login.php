<?php
session_start(); // A session lets you store login data across pages.
require '../config.php'; // This will have your DB connection

if(isset($_POST['login'])){ //if button with name login was clicked, execute code here
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    // Query admin table
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id=? AND password=MD5(?) LIMIT 1");
    $stmt->bind_param("ss", $student_id, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $_SESSION['students'] = $student_id;
        header("Location: home.php"); // redirect after login
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login | MNHS Portal</title>
<link rel="icon" type="image/x-icon" href="../img/mnhs.jpg" class="logo">
<link rel="stylesheet" href="../style.css">
<script src="../script.js" defer></script>
</head>
<body>

<header class="navbar">
    <div class="nav-left">
        <img src="../img/mnhs.jpg" alt="MNHS Logo" class="logo">
        <span class="portal-title">MNHS Student Portal</span>
    </div>
    <nav class="nav-right">
        <a href="../index.html">Home</a>
    </nav>
</header>

<section class="login-section">
    <div class="login-card">
        <h2>Student Login</h2>
        <p class="login-sub">Use your LRN and system-generated password.</p>

        <form action="login.php" method="POST" class="login-form">
            <div class="form-group">
                <label for="student_id">Learner Reference Number (LRN)</label>
                <input type="text" id="student_id" name="student_id" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <p class="password-error">
                    Password must be at least 8 characters long.
                </p>
            </div>

            <button type="submit" name="login" class="btn primary-btn">Login</button>
        </form>
    </div>
</section>

</body>
</html>