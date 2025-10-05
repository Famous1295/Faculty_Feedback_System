<?php
header("Content-Type: text/html; charset=UTF-8");
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $section = $conn->real_escape_string($_POST['section']);

  $sql = "INSERT INTO students (name, email, password, section) VALUES ('$name', '$email', '$password', '$section')";
  if ($conn->query($sql)) {
      echo "<script>alert('✅ Registration Successful! Please login now.'); window.location='student_login.php';</script>";
      exit();
  } else {
      $error = "❌ Email may already exist or input invalid.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Student Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Student Registration</h2>
  <?php if(isset($error)) echo "<p style='color:#fb7185;'>$error</p>"; ?>
  <form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <label>Section:</label>
    <select name="section" required>
      <option value="">--Select Section--</option>
      <?php
      // fetch sections dynamically
      $secs = $conn->query("SELECT * FROM sections");
      while ($s = $secs->fetch_assoc()) {
        echo "<option value='".htmlspecialchars($s['section_name'])."'>Sec-".htmlspecialchars($s['section_name'])."</option>";
      }
      ?>
    </select>

    <button type="submit">Register</button>
  </form>
  <p class="small-link">Already registered? <a href="student_login.php">Login</a></p>
</div>
</body>
</html>
