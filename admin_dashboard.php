<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include('db.php');

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

// Add Section
if (isset($_POST['add_section'])) {
  $section_name = $conn->real_escape_string($_POST['section_name']);
  if ($section_name !== '') {
      $conn->query("INSERT INTO sections (section_name) VALUES ('$section_name')");
      $_SESSION['message'] = "✅ Section '$section_name' added successfully!";
  }
}

// Add Faculty
if (isset($_POST['add_faculty'])) {
  $faculty_name = $conn->real_escape_string($_POST['faculty_name']);
  $subject = $conn->real_escape_string($_POST['subject']);
  $section_id = intval($_POST['section_id']);
  if ($faculty_name !== '' && $section_id > 0) {
      $conn->query("INSERT INTO faculty (faculty_name, subject, section_id) VALUES ('$faculty_name','$subject',$section_id)");
      $_SESSION['message'] = "✅ Faculty '$faculty_name' added successfully!";
  }
}

// Delete Faculty
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM faculty WHERE id=$id");
  $_SESSION['message'] = "✅ Faculty deleted successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container wide-container fade-in">
  <h1>👨‍💼 Admin Dashboard</h1>
  
  <?php if(isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
  <?php endif; ?>
  
  <div style="display:flex;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:1rem;">
    <a href="enhanced_stats.php" class="btn-success" style="padding:10px 20px;">📊 Enhanced Statistics</a>
    <a href="stats.php" style="padding:10px 20px;">📈 Basic Stats</a>
    <a href="logout.php" class="btn-danger" style="padding:10px 20px;">🚪 Logout</a>
  </div>

  <div class="flex-container">
    <div class="card">
      <h3>➕ Add Section</h3>
      <form method="POST">
        <input type="text" name="section_name" placeholder="Enter Section Name (e.g. C)" required>
        <button name="add_section">Add Section</button>
      </form>
    </div>

    <div class="card">
      <h3>👨‍🏫 Add Faculty</h3>
      <form method="POST">
        <input type="text" name="faculty_name" placeholder="Faculty Name" required>
        <input type="text" name="subject" placeholder="Subject (e.g. CN)" required>
        <select name="section_id" required>
          <option value="">Select Section</option>
          <?php
          $s = $conn->query("SELECT * FROM sections ORDER BY section_name");
          while ($sec = $s->fetch_assoc()) {
            echo "<option value='".intval($sec['id'])."'>Sec-".htmlspecialchars($sec['section_name'])."</option>";
          }
          ?>
        </select>
        <button name="add_faculty">Add Faculty</button>
      </form>
    </div>
  </div>

  <h3 style="margin-top:2rem;">📋 Faculty List</h3>
  <table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Subject</th>
        <th>Section</th>
        <th>Action</th>
    </tr>
    <?php
    $fac = $conn->query("SELECT f.*, s.section_name FROM faculty f JOIN sections s ON f.section_id=s.id ORDER BY s.section_name, f.faculty_name");
    while ($f = $fac->fetch_assoc()) {
      echo "<tr>
              <td>".intval($f['id'])."</td>
              <td>".htmlspecialchars($f['faculty_name'])."</td>
              <td>".htmlspecialchars($f['subject'])."</td>
              <td>Sec-".htmlspecialchars($f['section_name'])."</td>
              <td>
                <a href='?delete=".intval($f['id'])."' 
                   onclick='return confirm(\"Are you sure you want to delete ".htmlspecialchars($f['faculty_name'])."?\")'
                   style='color:#fb7185;'>❌ Delete</a>
              </td>
            </tr>";
    }
    ?>
  </table>
  
  <div style="text-align:center;margin-top:2rem;">
    <a href="home.php">← Back to Home</a>
  </div>
</div>

<script>
// Confirm before delete
function confirmDelete(name) {
    return confirm('Are you sure you want to delete ' + name + '?');
}
</script>
</body>
</html>