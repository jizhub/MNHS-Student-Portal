<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Login | MNHS Portal</title>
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
        <h2>Teacher Login</h2>
        <p class="login-sub">Login using your official DepEd Gmail account.</p>

        <form action="authenticate.php" method="POST" class="login-form">
            <div class="form-group">
                <label for="email">DepEd Gmail</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <p class="password-error">
                    Password must be at least 8 characters long.
                </p>
            </div>

            <button type="submit" class="btn primary-btn">Login</button>
        </form>
    </div>
</section>

</body>
</html>