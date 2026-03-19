<?php
include "db.php";
session_start();

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // இனி யார் லாகின் செய்தாலும் நேரடியாக Admin.php பக்கத்திற்குச் செல்லும்
        header("Location: admin.php");
        exit();
        
    } else {
        $error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .error-text { color: #ff4d4d; font-size: 14px; text-align: center; margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="background-overlay"></div>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card login-card p-4 shadow-lg">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">STOCK MANAGER</h3>
                <p class="text-muted small">Inventory & Asset Tracking</p>
            </div>

            <?php if (isset($error)) { echo "<p class='error-text'>$error</p>"; } ?>

            <form action="Login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="type here.." required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Log In</button>
            </form>
            <div class="text-center mt-4">
                <small class="text-muted">© 2026 Stock Management System</small>
            </div>
        </div>
    </div>
</body>
</html>