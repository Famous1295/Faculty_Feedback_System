<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Remove is_active check for now
    $result = $conn->query("SELECT * FROM students WHERE email='$email' LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['student'] = $row['name'];
            $_SESSION['student_id'] = $row['id'];
            $_SESSION['section'] = $row['section'];
            $_SESSION['student_email'] = $row['email'];
            
            header("Location: index.php");
            exit();
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ Email not found!";
    }
}

// Check for registration success message
if(isset($_SESSION['message'])) {
    $success_message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container fade-in">
    <h2>🎓 Student Login</h2>
    
    <?php if(isset($success_message)): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <label>📧 Email:</label>
        <input type="email" name="email" required placeholder="Enter your email">

        <label>🔒 Password:</label>
        <input type="password" name="password" required placeholder="Enter your password">

        <button type="submit">Login</button>
    </form>
    
    <div class="flex-container" style="justify-content: space-between; margin-top: 1rem;">
        <a href="home.php">← Back to Home</a>
        <a href="register.php">📝 New Student? Register</a>
    </div>
</div>
</body>
</html>