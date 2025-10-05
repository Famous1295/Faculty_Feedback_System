<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $conn->real_escape_string($_POST['username']);
  $password = $_POST['password'];

  $result = $conn->query("SELECT * FROM admin WHERE username='$username' LIMIT 1");
  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      $_SESSION['admin'] = $username;
      header("Location: admin_dashboard.php");
      exit();
    } else $error = "❌ Invalid password!";
  } else $error = "❌ Admin not found!";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Admin Login</h2>
  <?php if(isset($error)) echo "<p style='color:#fb7185;'>$error</p>"; ?>
  <form method="POST">
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
  </form>
  <p class="small-link" style="text-align:center;margin-top:12px;">
    <a href="home.php">← Back to Home</a>
</p>

</div>
</body>
</html>
