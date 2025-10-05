<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include('db.php');

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

$section_filter = isset($_GET['section']) ? $conn->real_escape_string($_GET['section']) : 'C';

// Simple query without joins
$sql = "
SELECT 
  faculty_name,
  ROUND(AVG((q1 + q2 + q3 + q4 + q5)/5), 2) AS avg_rating,
  COUNT(*) as feedback_count
FROM feedback 
WHERE section = '$section_filter'
GROUP BY faculty_name
ORDER BY avg_rating DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Simple Faculty Statistics</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container wide-container">
  <h2>📊 Faculty Statistics - Section <?= htmlspecialchars($section_filter) ?></h2>
  
  <div style="text-align: center; margin-bottom: 1rem;">
    <a href="admin_dashboard.php">← Back to Admin Dashboard</a>
  </div>

  <form method="GET" style="text-align: center;">
    <label>Select Section:</label>
    <select name="section" onchange="this.form.submit()" style="width: 200px; margin: 10px;">
      <?php
      $secs = $conn->query("SELECT * FROM sections ORDER BY section_name");
      while ($s = $secs->fetch_assoc()) {
        $sel = ($section_filter == $s['section_name']) ? "selected" : "";
        echo "<option value='".htmlspecialchars($s['section_name'])."' $sel>Sec-".htmlspecialchars($s['section_name'])."</option>";
      }
      ?>
    </select>
  </form>

  <?php if ($result && $result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Faculty Name</th>
          <th>Average Rating</th>
          <th>Feedback Count</th>
          <th>Performance</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): 
          $rating = $row['avg_rating'];
          $count = $row['feedback_count'];
          $percentage = ($rating / 5) * 100;
          $color = $percentage >= 80 ? 'var(--success-color)' : 
                  ($percentage >= 60 ? 'var(--warning-color)' : 'var(--danger-color)');
        ?>
        <tr>
          <td><?= htmlspecialchars($row['faculty_name']) ?></td>
          <td><strong><?= $rating ?>/5</strong></td>
          <td><?= $count ?></td>
          <td>
            <div style="display: flex; align-items: center; gap: 10px;">
              <div style="background: var(--border-color); border-radius: 10px; height: 20px; width: 150px;">
                <div style="background: <?= $color ?>; height: 100%; border-radius: 10px; width: <?= $percentage ?>%;"></div>
              </div>
              <span style="font-size: 0.9rem; color: var(--text-secondary);"><?= round($percentage, 1) ?>%</span>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
      <h3>📭 No Data Available</h3>
      <p>No feedback has been submitted for Section <?= htmlspecialchars($section_filter) ?> yet.</p>
    </div>
  <?php endif; ?>
</div>
</body>
</html>