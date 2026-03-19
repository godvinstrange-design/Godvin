<?php
include "db.php";

if (isset($_POST['username']) && isset($_POST['password'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // default role = user
  $role = "user";

  $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

  if (mysqli_num_rows($check) > 0) {
    $error = "Username already exists";
  } else {
    $sql = "INSERT INTO users(username,password,role)
                VALUES('$username','$password','$role')";

    mysqli_query($conn, $sql);

    header("Location: Login.php");
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Stock Management - Login</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="style.css">

  <style>
    .error-text {
      color: red;
      text-align: center;
      font-size: 14px;
      margin-bottom: 10px;
    }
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

      <?php if (isset($error)) {
        echo "<p class='error-text'>$error</p>";
      } ?>

      <form method="POST" action="Signin.php">

        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" placeholder="type here.." required>
        </div>

        <div class="mb-3">

          <label class="form-label">Password</label>

          <div class="input-group">

            <input type="password" name="password" id="password"
              class="form-control" placeholder="••••••••" required>

            <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
              <i class="bi bi-eye" id="toggleIcon"></i>
            </span>

          </div>

        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">
          Submit
        </button>

      </form>

      <div class="text-center mt-4">
        <small class="text-muted">© 2026 Stock Management System</small>
      </div>

    </div>

  </div>

  <script>
    function togglePassword() {
      var password = document.getElementById("password");
      var icon = document.getElementById("toggleIcon");

      if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
      } else {
        password.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
      }

    }
  </script>

</body>

</html>